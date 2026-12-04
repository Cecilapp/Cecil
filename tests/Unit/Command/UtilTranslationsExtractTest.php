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

namespace Cecil\Test\Unit\Command;

use Cecil\Application;
use Cecil\Exception\RuntimeException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Yaml\Yaml;

class UtilTranslationsExtractTest extends TestCase
{
    private string $tmpDir;
    private Filesystem $fs;
    private CommandTester $tester;

    protected function setUp(): void
    {
        $this->fs = new Filesystem();
        $this->tmpDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cecil-translations-extract-test-' . uniqid('', true);
        $this->fs->dumpFile($this->path('cecil.yml'), "title: My site\n");
        $this->fs->dumpFile($this->path('layouts/index.html.twig'), "{{ 'Hello'|trans }}");
        $this->fs->dumpFile($this->path('schemas/blog.yml'), "author: {type: string, label: Author, description: Name of the author.}\ncover:\n  type: map\n  label: Cover\n  fields:\n    alt: {type: string, label: Alternative text}\nauthors: {type: list, items: {type: map, fields: {name: {type: string, label: Author}}}}\ntags: string\n");
        $this->fs->dumpFile($this->path('translations/schemas.fr.yml'), "Author: Auteur\nOld: Ancien\n");
        $this->tester = new CommandTester((new Application())->find('util:translations:extract'));
    }

    protected function tearDown(): void
    {
        $this->fs->remove($this->tmpDir);
    }

    public function testLabelsAndDescriptionsOfSchemasAreExtractedInTheSchemasDomain(): void
    {
        $this->execute(['--save' => true]);

        self::assertSame([
            'Alternative text'    => 'NEW_Alternative text',
            'Author'              => 'Auteur',
            'Cover'               => 'NEW_Cover',
            'Name of the author.' => 'NEW_Name of the author.',
        ], $this->translations('schemas.fr.yml'));
        // templates messages stay in their own domain
        self::assertSame(['Hello' => 'NEW_Hello'], $this->translations('messages.fr.yml'));
    }

    public function testSchemasOfAGivenThemeAreMerged(): void
    {
        $this->fs->dumpFile($this->path('themes/links/schemas/index.yml'), "blocks: {type: list, label: Blocks}\n");
        $this->fs->dumpFile($this->path('themes/links/layouts/index.html.twig'), "{{ 'Share'|trans }}");

        $this->execute(['--save' => true, '--theme' => 'links']);

        $translations = $this->translations('schemas.fr.yml');
        self::assertSame('NEW_Blocks', $translations['Blocks']);
        self::assertSame('Ancien', $translations['Old']); // merged: obsolete messages are kept
    }

    public function testThemeWithoutLayoutsIsAccepted(): void
    {
        $this->fs->dumpFile($this->path('themes/schemas-only/schemas/index.yml'), "blocks: {type: list, label: Blocks}\n");

        $this->execute(['--save' => true, '--theme' => 'schemas-only']);

        self::assertSame('NEW_Blocks', $this->translations('schemas.fr.yml')['Blocks']);
        self::assertSame(['Hello' => 'NEW_Hello'], $this->translations('messages.fr.yml'));
    }

    public function testSiteWithoutLayoutsIsAccepted(): void
    {
        $this->fs->remove($this->path('layouts'));

        $this->execute(['--save' => true]);

        self::assertSame('NEW_Cover', $this->translations('schemas.fr.yml')['Cover']);
    }

    public function testYamlFilesCanBeSavedWithTheYamlExtension(): void
    {
        $this->fs->rename($this->path('translations/schemas.fr.yml'), $this->path('translations/schemas.fr.yaml'));

        $this->execute(['--save' => true, '--extension' => 'yaml']);

        self::assertFileDoesNotExist($this->path('translations/schemas.fr.yml'));
        self::assertSame('Auteur', $this->translations('schemas.fr.yaml')['Author']); // existing translations are kept
        self::assertArrayNotHasKey('Old', $this->translations('schemas.fr.yaml'));
        self::assertSame(['Hello' => 'NEW_Hello'], $this->translations('messages.fr.yaml'));
    }

    public function testInvalidExtensionIsRejected(): void
    {
        foreach ([['--extension' => 'json'], ['--extension' => 'yaml', '--format' => 'po']] as $options) {
            try {
                $this->tester->execute(
                    ['path' => $this->tmpDir, '--locale' => 'fr', '--save' => true, ...$options],
                    ['verbosity' => OutputInterface::VERBOSITY_DEBUG]
                );
                self::fail('A RuntimeException should have been thrown.');
            } catch (RuntimeException $e) {
                self::assertStringContainsString('extension', $e->getMessage());
            } finally {
                putenv('CECIL_DEBUG');
            }
        }
    }

    public function testUnknownThemeIsRejected(): void
    {
        try {
            $this->tester->execute(
                ['path' => $this->tmpDir, '--locale' => 'fr', '--show' => true, '--theme' => 'unknown'],
                ['verbosity' => OutputInterface::VERBOSITY_DEBUG]
            );
            self::fail('A RuntimeException should have been thrown.');
        } catch (RuntimeException $e) {
            self::assertStringContainsString('The theme "unknown" does not exist', $e->getMessage());
        } finally {
            putenv('CECIL_DEBUG');
        }
    }

    public function testMessagesAreShownByDomain(): void
    {
        $this->execute(['--show' => true]);

        $display = $this->tester->getDisplay();
        self::assertStringContainsString('schemas', $display);
        self::assertStringContainsString('Name of the author.', $display);
        self::assertStringContainsString('Hello', $display);
    }

    /**
     * @param array<string, mixed> $options
     */
    private function execute(array $options): void
    {
        $this->tester->execute(['path' => $this->tmpDir, '--locale' => 'fr', ...$options]);
        $this->tester->assertCommandIsSuccessful();
    }

    /**
     * @return array<string, mixed>
     */
    private function translations(string $file): array
    {
        $translations = Yaml::parseFile($this->path('translations/' . $file));
        ksort($translations);

        return $translations;
    }

    private function path(string $path): string
    {
        return $this->tmpDir . DIRECTORY_SEPARATOR . $path;
    }
}
