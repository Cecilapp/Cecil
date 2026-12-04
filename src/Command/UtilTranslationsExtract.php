<?php

/**
 * This file is part of Cecil.
 *
 * (c) Arnaud Ligny <arnaud@ligny.fr>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Cecil\Command;

use Cecil\Config\SchemaLoader;
use Cecil\Config\SchemaTranslator;
use Cecil\Exception\RuntimeException;
use Cecil\Util;
use Symfony\Bridge\Twig\Translation\TwigExtractor;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Translation\Catalogue\OperationInterface;
use Symfony\Component\Translation\Catalogue\MergeOperation;
use Symfony\Component\Translation\Catalogue\TargetOperation;
use Symfony\Component\Translation\Dumper\PoFileDumper;
use Symfony\Component\Translation\Dumper\YamlFileDumper;
use Symfony\Component\Translation\MessageCatalogue;
use Symfony\Component\Translation\MessageCatalogueInterface;
use Symfony\Component\Translation\Reader\TranslationReader;
use Symfony\Component\Translation\Writer\TranslationWriter;
use Symfony\Component\Translation\Loader\PoFileLoader;
use Symfony\Component\Translation\Loader\YamlFileLoader;

/**
 * UtilTranslationsExtract command.
 *
 * This command extracts translation strings from templates (`messages` domain) and from the labels and descriptions
 * of the front matter schemas (`schemas` domain), and allows saving them into the translation files.
 * It can also display the extracted messages in the console.
 */
class UtilTranslationsExtract extends AbstractCommand
{
    /**
     * Extensions of the YAML translation files.
     */
    private const array YAML_EXTENSIONS = ['yml', 'yaml'];

    private TranslationWriter $writer;
    private TranslationReader $reader;
    private TwigExtractor $extractor;

    #[\Override]
    protected function configure(): void
    {
        $this
            ->setName('util:translations:extract')
            ->setDescription('Extracts translations from templates and front matter schemas')
            ->setDefinition([
                new InputArgument('path', InputArgument::OPTIONAL, 'Use the given path as working directory'),
                new InputOption('locale', null, InputOption::VALUE_REQUIRED, 'Set the locale'),
                new InputOption('show', null, InputOption::VALUE_NONE, 'Display translation messages in the console, as a list'),
                new InputOption('save', null, InputOption::VALUE_NONE, 'Save translation messages into the translation file'),
                new InputOption('format', null, InputOption::VALUE_REQUIRED, 'Set the output format (yaml, po)', 'yaml'),
                new InputOption('extension', null, InputOption::VALUE_REQUIRED, 'Set the extension of the YAML files (yml, yaml)', 'yml'),
                new InputOption('theme', null, InputOption::VALUE_REQUIRED, 'Merge translation messages from a given theme'),
            ])
            ->setHelp(
                <<<'EOF'
The <info>%command.name%</> command extracts translation strings from your templates, and the labels and descriptions
of your front matter schemas (saved into the <comment>schemas</comment> translation file).

  <info>%command.full_name% --locale=code --show</>
  <info>%command.full_name% --locale=code --show path/to/the/working/directory</>

To <comment>save</comment> translations into the translation file, run:

  <info>%command.full_name% --locale=code --save</>

To save translations into a specific <comment>format</comment>, run:

  <info>%command.full_name% --locale=code --save --format=po</>

To save YAML translations with the <comment>extension</comment> <comment>.yaml</comment> (<comment>.yml</comment> by default), run:

  <info>%command.full_name% --locale=code --save --extension=yaml</>

To extract and merge translations from a specific <comment>theme</comment>, run:

  <info>%command.full_name% --locale=code --save --theme=theme-name</>
EOF
            );
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $config = $this->getBuilder()->getConfig();
        $layoutsPath = [$config->getLayoutsPath()];
        $translationsPath = $config->getTranslationsPath();

        $this->io->title('Extract translations from templates and front matter schemas');

        $this->initTranslationComponents();

        $this->checkOptions($input);

        // YAML files written with the given extension (an existing file with the other one is read, but not replaced)
        $this->writer->addDumper('yaml', new YamlFileDumper($input->getOption('extension')));

        if ($input->getOption('theme')) {
            if (!is_dir(Util::joinFile($config->getThemesPath(), $input->getOption('theme')))) {
                throw new RuntimeException(\sprintf('The theme "%s" does not exist in the "themes" directory', $input->getOption('theme')));
            }
            $layoutsPath[] = $config->getThemeDirPath($input->getOption('theme'));
        }
        // a site or a theme can have no templates (e.g. a theme with front matter schemas only)
        $layoutsPath = array_values(array_filter($layoutsPath, 'is_dir'));

        $this->initTwigExtractor($layoutsPath);

        $output->writeln(\sprintf('Generating "<info>%s</info>" translation file', $input->getOption('locale')));

        $output->writeln('Parsing templates...');
        $extractedCatalogue = $this->extractMessages($input->getOption('locale'), $layoutsPath, 'NEW_');

        $output->writeln('Parsing front matter schemas...');
        $this->extractSchemasMessages($extractedCatalogue, $input->getOption('theme'), 'NEW_');

        $output->writeln('Loading translation file...');
        $currentCatalogue = $this->loadCurrentMessages($input->getOption('locale'), $translationsPath);

        // processing translations catalogues
        try {
            $operation = $input->getOption('theme')
                ? new MergeOperation($currentCatalogue, $extractedCatalogue)
                : new TargetOperation($currentCatalogue, $extractedCatalogue);
        } catch (\Exception $e) {
            throw new RuntimeException($e->getMessage());
        }

        // show compiled list of messages
        if (true === $input->getOption('show')) {
            try {
                $this->dumpMessages($operation);
            } catch (\Exception $e) {
                throw new RuntimeException('Error while displaying messages: ' . $e->getMessage());
            }
        }

        // save the file
        if (true === $input->getOption('save')) {
            try {
                $this->saveDump($operation->getResult(), $input->getOption('format'), $translationsPath);
            } catch (\InvalidArgumentException $e) {
                throw new RuntimeException('Error while saving translation file: ' . $e->getMessage());
            }
        }

        return Command::SUCCESS;
    }

    private function checkOptions(InputInterface $input): void
    {
        if (!$input->getOption('locale')) {
            throw new RuntimeException('You must specify a locale with `--locale` option');
        }
        if (true !== $input->getOption('save') && true !== $input->getOption('show')) {
            throw new RuntimeException('You must choose to display (`--show`) and/or save (`--save`) the translations');
        }
        if (!\in_array($input->getOption('format'), $this->writer->getFormats(), true)) {
            throw new RuntimeException(\sprintf('Supported formats are: %s', implode(', ', $this->writer->getFormats())));
        }
        if (!\in_array($input->getOption('extension'), self::YAML_EXTENSIONS, true)) {
            throw new RuntimeException(\sprintf('Supported extensions of the YAML files are: %s', implode(', ', self::YAML_EXTENSIONS)));
        }
        if ($input->getOption('format') !== 'yaml' && $input->getOption('extension') !== 'yml') {
            throw new RuntimeException('The `--extension` option only applies to the `yaml` format');
        }
    }

    private function initTranslationComponents(): void
    {
        $this->reader = new TranslationReader();
        foreach (self::YAML_EXTENSIONS as $extension) {
            $this->reader->addLoader($extension, new YamlFileLoader());
        }
        $this->reader->addLoader('po', new PoFileLoader());
        $this->writer = new TranslationWriter();
        $this->writer->addDumper('yaml', new YamlFileDumper());
        $this->writer->addDumper('po', new PoFileDumper());
    }

    /**
     * @param string|array<int, string> $layoutsPath
     */
    private function initTwigExtractor(string|array $layoutsPath = []): void
    {
        $twig = (new \Cecil\Renderer\Twig($this->getBuilder(), $layoutsPath))->getTwig();
        $this->extractor = new TwigExtractor($twig);
    }

    /**
     * @param string|array<int, string> $layoutsPath
     */
    private function extractMessages(string $locale, string|array $layoutsPath, string $prefix): MessageCatalogue
    {
        $extractedCatalogue = new MessageCatalogue($locale);
        $this->extractor->setPrefix($prefix);
        $layoutsPath = \is_array($layoutsPath) ? $layoutsPath : [$layoutsPath];
        foreach ($layoutsPath as $path) {
            $this->extractor->extract($path, $extractedCatalogue);
        }

        return $extractedCatalogue;
    }

    /**
     * Adds the labels and descriptions of the front matter schemas (`pages.schema`: those of the site and of its themes)
     * to the catalogue, in the `schemas` domain, and those of the `schemas` directory of the given theme.
     */
    private function extractSchemasMessages(MessageCatalogue $catalogue, ?string $theme, string $prefix): void
    {
        $config = $this->getBuilder()->getConfig();
        $schemas = (array) ($config->get('pages.schema') ?? []);
        if ($theme !== null) {
            $schemas = SchemaLoader::merge(SchemaLoader::load($config->getThemeDirPath($theme, SchemaLoader::DIR)), $schemas);
        }
        foreach (SchemaTranslator::texts($schemas) as $text) {
            $catalogue->set($text, $prefix . $text, SchemaTranslator::DOMAIN);
        }
    }

    private function loadCurrentMessages(string $locale, string $translationsPath): MessageCatalogue
    {
        $currentCatalogue = new MessageCatalogue($locale);
        if (is_dir($translationsPath)) {
            $this->reader->read($translationsPath, $currentCatalogue);
        }

        return $currentCatalogue;
    }

    private function saveDump(MessageCatalogueInterface $messageCatalogue, string $format, string $translationsPath): void
    {
        if (!$messageCatalogue instanceof MessageCatalogue) {
            throw new RuntimeException(\sprintf('Unable to write catalogue of type "%s".', $messageCatalogue::class));
        }
        $this->io->writeln('Writing file...');
        $this->writer->write($messageCatalogue, $format, ['path' => $translationsPath]);
        $this->io->success('Translation file have been successfully updated.');
    }

    private function dumpMessages(OperationInterface $operation): void
    {
        $messagesCount = 0;
        $this->io->newLine();
        $domains = $operation->getDomains();
        foreach ($domains as $domain) {
            if (\count($domains) > 1) {
                $this->io->section($domain);
            }
            $newKeys = array_keys($operation->getNewMessages($domain));
            $allKeys = array_keys($operation->getMessages($domain));
            $list = array_merge(
                array_diff($allKeys, $newKeys),
                array_map(fn ($key) => \sprintf('<fg=green>%s</>', $key), $newKeys),
                array_map(
                    fn ($key) => \sprintf('<fg=red>%s</>', $key),
                    array_keys($operation->getObsoleteMessages($domain))
                )
            );
            $domainMessagesCount = \count($list);
            sort($list);
            $this->io->listing($list);
            $messagesCount += $domainMessagesCount;
        }

        $this->io->success(
            \sprintf('%d message%s successfully extracted.', $messagesCount, $messagesCount > 1 ? 's were' : ' was')
        );
    }
}
