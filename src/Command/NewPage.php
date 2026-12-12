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

use Cecil\Exception\RuntimeException;
use Cecil\Util;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Yaml\Yaml;
use Twig\Environment;
use Twig\Error\Error as TwigError;
use Twig\Loader\ArrayLoader;
use Twig\TwigFilter;

/**
 * NewPage command.
 *
 * This command creates a new page file in the specified directory.
 * It allows users to define the page name, whether to slugify the file name, add a date prefix,
 * and whether to open the file in an editor after creation.
 */
class NewPage extends AbstractCommand
{
    /**
     * {@inheritdoc}
     */
    #[\Override]
    protected function configure()
    {
        $this
            ->setName('new:page')
            ->setDescription('Creates a new page')
            ->setDefinition([
                new InputArgument('path', InputArgument::OPTIONAL, 'Use the given path as working directory'),
                new InputOption('name', null, InputOption::VALUE_REQUIRED, 'Page path name'),
                new InputOption('slugify', null, InputOption::VALUE_NEGATABLE, 'Slugify file name (or disable --no-slugify)'),
                new InputOption('prefix', 'p', InputOption::VALUE_NONE, 'Prefix the file name with the current date (`YYYY-MM-DD`)'),
                new InputOption('model', null, InputOption::VALUE_REQUIRED, 'Use this model of the `models` directory instead of the one of the section'),
                new InputOption('force', 'f', InputOption::VALUE_NONE, 'Override the file if already exist'),
                new InputOption('open', 'o', InputOption::VALUE_NONE, 'Open editor automatically'),
                new InputOption('editor', null, InputOption::VALUE_REQUIRED, 'Editor to use with open option'),
            ])
            ->setHelp(
                <<<'EOF'
The <info>%command.name%</> command creates a new page file.
If you run this command without any options, it will ask you for the page name and other options.

  <info>%command.full_name%</>
  <info>%command.full_name% --name=path/to/a-page.md</>
  <info>%command.full_name% --name="path/to/A Page.md" --slugify</>

To create a new page with a <comment>date prefix</comment> (e.g. `YYYY-MM-DD`), run:

  <info>%command.full_name% --prefix</>

To create a new page from <comment>another model</comment> than the one of its section (e.g. `models/event.md`), run:

  <info>%command.full_name% --name=blog/my-party.md --model=event</>

To create a new page and open it with an <comment>editor</comment>, run:

  <info>%command.full_name% --open --editor=editor</>

To <comment>override</comment> an existing page, run:

  <info>%command.full_name% --force</>
EOF
            );
    }

    /**
     * {@inheritdoc}
     *
     * @throws RuntimeException
     */
    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $name = (string) $input->getOption('name');
        $slugify = $input->getOption('slugify');
        $prefix = (bool) $input->getOption('prefix');
        $modelName = $input->getOption('model');
        $force = (bool) $input->getOption('force');
        $open = (bool) $input->getOption('open');
        $editor = $input->getOption('editor');

        $this->io->title('Create a new page');
        try {
            // ask
            if (empty($name)) {
                $name = $this->io->ask('Give a name for the page file:', 'new-page.md');
                $slugify = ($slugify !== null) ? $slugify : $this->io->confirm('Slugify the file name?', true);
                $prefix = ($prefix !== false) ?: $this->io->confirm('Add date prefix to the filename?', false);
                $open = ($open !== false) ?: $this->io->confirm('Open the created file with your editor?', false);
                if ($open && !$this->getBuilder()->getConfig()->has('editor')) {
                    $editor = ($editor !== null) ? $editor : $this->io->ask('Which editor do you want to use?');
                }
            }
            // parse given path name
            $nameParts = pathinfo($name);
            $dirname = trim($nameParts['dirname'] ?? '', '.');
            $basename = $nameParts['basename'];
            $extension = $nameParts['extension'] ?? '';
            $title = $extension !== '' ? substr($basename, 0, -\strlen(".$extension")) : $basename;
            // define file name (and slugify if needed)
            $filename = $slugify ? Util\Slugifier::slugify($basename) : $basename;
            // check extension
            if (!\in_array($extension, (array) $this->getBuilder()->getConfig()->get('pages.ext'))) {
                $title = $filename;
                $filename = trim("$filename.md"); // add a valid file extension
            }
            $title = trim(ucfirst(str_replace('-', ' ', $title)));
            $date = date('Y-m-d');
            // add date prefix?
            $datePrefix = $prefix ? \sprintf('%s-', $date) : '';
            // define target path
            $fileRelativePath = \sprintf(
                '%s%s%s%s%s',
                (string) $this->getBuilder()->getConfig()->get('pages.dir'),
                DIRECTORY_SEPARATOR,
                empty($dirname) ? '' : $dirname . DIRECTORY_SEPARATOR,
                $datePrefix,
                $filename
            );
            $filePath = Util::joinFile($this->getPath(), $fileRelativePath);
            // ask to override existing file?
            if (Util\File::getFS()->exists($filePath) && !$force) {
                $this->io->warning(\sprintf('The file "%s" already exists.', $fileRelativePath));
                if (!$this->io->confirm('Do you want to override it?', false)) {
                    return Command::SUCCESS;
                }
            }
            // creates a new file
            $section = (string) strstr(str_replace('\\', '/', $dirname) . '/', '/', true);
            $model = $modelName !== null ? $this->getModel((string) $modelName) : $this->findModel($section);
            $fileContent = $this->renderModel($model, [
                'title'   => $title,
                'date'    => $date,
                'name'    => pathinfo($filename, PATHINFO_FILENAME),
                'section' => $section,
                'path'    => str_replace('\\', '/', ltrim(\sprintf('%s/%s%s', $dirname, $datePrefix, $filename), '/')),
                'site'    => $this->getBuilder()->getConfig()->export(),
            ]);
            Util\File::getFS()->dumpFile($filePath, $fileContent);
            // done
            if ($output->isDecorated()) {
                $output->write(\sprintf("\033\143"));
            }
            $this->io->success(\sprintf('File created with "%s" model at %s', $model['name'], $filePath));
            // open editor?
            if ($open) {
                if ($editor === null) {
                    if (!$this->getBuilder()->getConfig()->has('editor')) {
                        $this->io->caution('No editor configured.');

                        return Command::SUCCESS;
                    }
                    $editor = (string) $this->getBuilder()->getConfig()->get('editor');
                }
                $this->io->info(\sprintf('Opening file with %s...', ucfirst($editor)));
                $this->openEditor($filePath, $editor);
            }
        } catch (\Exception $e) {
            throw new RuntimeException(\sprintf($e->getMessage()));
        }

        return Command::SUCCESS;
    }

    /**
     * Finds the page model of the section and returns its [name, content].
     *
     * @return array{name: string, content: string}
     *
     * @throws RuntimeException
     */
    private function findModel(string $section): array
    {
        $name = $section ?: 'default';
        if (file_exists($model = Util::joinFile($this->getPath(), 'models', "$name.md"))) {
            if (false === $content = Util\File::fileGetContents($model)) {
                throw new RuntimeException(\sprintf('Unable to read model file "%s".', $model));
            }

            return [
                'name'    => $name,
                'content' => $content,
            ];
        }

        $content = <<<'EOT'
---
title: {{ title|yaml_encode }}
date: {{ date }}
published: true
---
_Your content here_

EOT;

        return [
            'name'    => $name,
            'content' => $content,
        ];
    }

    /**
     * Returns the [name, content] of the given model of the `models` directory (`event` or `event.md`).
     *
     * @return array{name: string, content: string}
     *
     * @throws RuntimeException
     */
    private function getModel(string $name): array
    {
        $name = (string) preg_replace('/\.md$/', '', $name);
        if ($name === '' || preg_match('#[/\\\\]#', $name) || str_starts_with($name, '.')) {
            throw new RuntimeException(\sprintf('Invalid model name "%s".', $name));
        }
        $model = Util::joinFile($this->getPath(), 'models', "$name.md");
        if (!file_exists($model)) {
            throw new RuntimeException(\sprintf('The "%s" model does not exist (%s).', $name, $model));
        }
        if (false === $content = Util\File::fileGetContents($model)) {
            throw new RuntimeException(\sprintf('Unable to read model file "%s".', $model));
        }

        return [
            'name'    => $name,
            'content' => $content,
        ];
    }

    /**
     * Renders the page model with Twig.
     *
     * Legacy `%title%` and `%date%` placeholders are still supported (deprecated).
     *
     * @param array{name: string, content: string} $model
     * @param array<string, mixed>                 $variables
     *
     * @throws RuntimeException
     */
    private function renderModel(array $model, array $variables): string
    {
        $content = $model['content'];
        if (str_contains($content, '%title%') || str_contains($content, '%date%')) {
            $this->io->warning(\sprintf(
                'The "%%title%%" and "%%date%%" placeholders of the "%s" model are deprecated: use "{{ title }}" and "{{ date }}" instead.',
                $model['name']
            ));
            $content = str_replace(['%title%', '%date%'], ['{{ title }}', '{{ date }}'], $content);
        }

        $twig = new Environment(new ArrayLoader([$model['name'] => $content]), [
            'autoescape'       => false,
            'strict_variables' => true,
        ]);
        $twig->addFilter(new TwigFilter('yaml_encode', fn ($value): string => Yaml::dump($value, 0)));
        $twig->addFilter(new TwigFilter('slugify', fn (string $value): string => Util\Slugifier::slugify($value)));

        try {
            return $twig->render($model['name'], $variables);
        } catch (TwigError $e) {
            throw new RuntimeException(\sprintf('Unable to render the "%s" model: %s', $model['name'], $e->getMessage()));
        }
    }
}
