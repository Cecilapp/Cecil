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

namespace Cecil\Test\Unit\Config;

use Cecil\Config;
use Cecil\Config\SchemaTranslator;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;

class SchemaTranslatorTest extends TestCase
{
    private string $sourceDir;

    private Filesystem $filesystem;

    protected function setUp(): void
    {
        $this->filesystem = new Filesystem();
        $this->sourceDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cecil-schema-translator-test-' . uniqid('', true);
        $this->filesystem->mkdir($this->sourceDir);
    }

    protected function tearDown(): void
    {
        $this->filesystem->remove($this->sourceDir);
    }

    public function testLabelsAndDescriptionsAreTranslatedRecursively(): void
    {
        $this->dump('translations/schemas.fr.yaml', "Blocks: Blocs\n'Blocks of the page.': Blocs de la page.\nType: Type de bloc\nLinks: Liens\nTitle: Titre\n");
        $schemas = [
            'index' => [
                'blocks' => [
                    'type'        => 'list',
                    'label'       => 'Blocks',
                    'description' => 'Blocks of the page.',
                    'items'       => [
                        'type'   => 'map',
                        'fields' => [
                            'type'  => ['type' => 'string', 'label' => 'Type', 'enum' => ['Links']],
                            'items' => ['type' => 'list', 'label' => 'Links', 'items' => ['type' => 'map', 'fields' => ['title' => ['type' => 'string', 'label' => 'Title']]]],
                            'other' => 'string',
                        ],
                    ],
                ],
                'author' => 'string',
            ],
        ];

        $translated = $this->translator()->translateSchemas($schemas, 'fr');
        $blocks = $translated['index']['blocks'];

        self::assertSame('Blocs', $blocks['label']);
        self::assertSame('Blocs de la page.', $blocks['description']);
        self::assertSame('Type de bloc', $blocks['items']['fields']['type']['label']);
        self::assertSame(['Links'], $blocks['items']['fields']['type']['enum']); // other rules are kept as written
        self::assertSame('Liens', $blocks['items']['fields']['items']['label']);
        self::assertSame('Titre', $blocks['items']['fields']['items']['items']['fields']['title']['label']);
        self::assertSame('string', $blocks['items']['fields']['other']);
        self::assertSame('string', $translated['index']['author']);
    }

    public function testTextWithoutTranslationIsKept(): void
    {
        $this->dump('translations/schemas.fr.yaml', "Blocks: Blocs\n");
        $translator = $this->translator();

        self::assertSame('Cover', $translator->trans('Cover', 'fr'));
        self::assertSame('Blocks', $translator->trans('Blocks', 'en'));
        self::assertSame('Blocks', $translator->trans('Blocks')); // default language
    }

    public function testDefaultLanguageIsNotAFallback(): void
    {
        $this->dump('translations/schemas.fr.yaml', "Blocks: Blocs\n");
        $translator = $this->translator(['language' => 'fr', 'languages' => [['code' => 'fr', 'name' => 'Français', 'locale' => 'fr_FR'], ['code' => 'en', 'name' => 'English', 'locale' => 'en_US']]]);

        self::assertSame('Blocs', $translator->trans('Blocks'));
        self::assertSame('Blocks', $translator->trans('Blocks', 'en'));
    }

    public function testLocaleWithRegionLoadsTheFilesOfItsLanguage(): void
    {
        $this->dump('translations/schemas.fr.yaml', "Blocks: Blocs\nTitle: Titre\n");
        $this->dump('translations/schemas.fr_CA.yaml', "Title: Titre (CA)\n");
        $translator = $this->translator(['languages' => [['code' => 'en', 'name' => 'English', 'locale' => 'en'], ['code' => 'fr-CA', 'name' => 'Français', 'locale' => 'fr_CA']]]);

        self::assertSame('Blocs', $translator->trans('Blocks', 'fr-CA'));
        self::assertSame('Titre (CA)', $translator->trans('Title', 'fr-CA'));
    }

    public function testSiteOverridesThemesAndFirstThemeOverridesTheOthers(): void
    {
        $this->dump('themes/base/translations/schemas.fr.yaml', "Blocks: Blocs (base)\nLinks: Liens (base)\nTitle: Titre (base)\n");
        $this->dump('themes/child/translations/schemas.fr.yaml', "Links: Liens (child)\nTitle: Titre (child)\n");
        $this->dump('translations/schemas.fr.yml', "Title: Titre (site)\n");
        $translator = $this->translator(['theme' => ['child', 'base']]);

        self::assertSame('Blocs (base)', $translator->trans('Blocks', 'fr'));
        self::assertSame('Liens (child)', $translator->trans('Links', 'fr'));
        self::assertSame('Titre (site)', $translator->trans('Title', 'fr'));
    }

    public function testMessagesOfTemplatesAreNotUsed(): void
    {
        $this->dump('translations/messages.fr.yaml', "Blocks: Blocs\n");

        self::assertSame('Blocks', $this->translator()->trans('Blocks', 'fr'));
    }

    /**
     * @param array<string, mixed> $config
     */
    private function translator(array $config = []): SchemaTranslator
    {
        $config = array_replace([
            'languages' => [
                ['code' => 'en', 'name' => 'English', 'locale' => 'en'],
                ['code' => 'fr', 'name' => 'Français', 'locale' => 'fr_FR'],
            ],
        ], $config);

        return new SchemaTranslator((new Config($config))->setSourceDir($this->sourceDir));
    }

    private function dump(string $file, string $content): void
    {
        $this->filesystem->dumpFile($this->sourceDir . '/' . $file, $content);
    }
}
