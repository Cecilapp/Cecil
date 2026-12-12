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

class NewPageTest extends TestCase
{
    private string $tmpDir;
    private Filesystem $fs;
    private CommandTester $tester;

    protected function setUp(): void
    {
        $this->fs = new Filesystem();
        $this->tmpDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cecil-newpage-test-' . uniqid('', true);
        $this->fs->dumpFile($this->path('cecil.yml'), "title: My site\nauthor:\n  name: Jane Doe\n");
        $this->tester = new CommandTester((new Application())->find('new:page'));
    }

    protected function tearDown(): void
    {
        $this->fs->remove($this->tmpDir);
    }

    public function testBuiltInModel(): void
    {
        $this->execute('blog/my-first-post.md');

        $frontmatter = $this->frontmatter('pages/blog/my-first-post.md');
        self::assertSame('My first post', $frontmatter['title']);
        self::assertSame(date('Y-m-d'), date('Y-m-d', $frontmatter['date']));
        self::assertTrue($frontmatter['published']);
    }

    public function testBuiltInModelEscapesTitle(): void
    {
        $this->execute("it's #1.md", ['--slugify' => false]);

        $frontmatter = $this->frontmatter("pages/it's #1.md");
        self::assertSame("It's #1", $frontmatter['title']);
    }

    public function testTwigModel(): void
    {
        $this->fs->dumpFile($this->path('models/blog.md'), <<<'EOT'
---
title: {{ title|yaml_encode }}
date: {{ date|date('Y-m-d') }}
author: {{ site.author.name }}
slug: {{ title|slugify }}
---
{{ name }} | {{ section }} | {{ path }}
EOT);
        $this->execute('blog/hello-world.md', ['--prefix' => true]);

        $file = 'pages/blog/' . date('Y-m-d') . '-hello-world.md';
        $frontmatter = $this->frontmatter($file);
        self::assertSame('Hello world', $frontmatter['title']);
        self::assertSame('Jane Doe', $frontmatter['author']);
        self::assertSame('hello-world', $frontmatter['slug']);
        self::assertStringEndsWith(\sprintf('hello-world | blog | blog/%s-hello-world.md', date('Y-m-d')), $this->read($file));
        self::assertStringContainsString('model at', $this->tester->getDisplay());
    }

    public function testSectionModelInSubfolder(): void
    {
        $this->fs->dumpFile($this->path('models/blog.md'), "---\ntitle: {{ title|yaml_encode }}\nsection: {{ section }}\n---\n");
        $this->execute('blog/2026/my-post.md');

        $frontmatter = $this->frontmatter('pages/blog/2026/my-post.md');
        self::assertSame('My post', $frontmatter['title']);
        self::assertSame('blog', $frontmatter['section']);
        self::assertStringContainsString('"blog" model', $this->tester->getDisplay());
    }

    public function testGivenModel(): void
    {
        $this->fs->dumpFile($this->path('models/blog.md'), "---\ntitle: {{ title|yaml_encode }}\ntype: post\n---\n");
        $this->fs->dumpFile($this->path('models/event.md'), "---\ntitle: {{ title|yaml_encode }}\nsection: {{ section }}\ntype: event\n---\n");
        $this->execute('blog/my-party.md', ['--model' => 'event']);

        $frontmatter = $this->frontmatter('pages/blog/my-party.md');
        self::assertSame('My party', $frontmatter['title']);
        self::assertSame('blog', $frontmatter['section']);
        self::assertSame('event', $frontmatter['type']);
        self::assertStringContainsString('"event" model', $this->tester->getDisplay());

        $this->execute('blog/other-party.md', ['--model' => 'event.md']);
        self::assertSame('event', $this->frontmatter('pages/blog/other-party.md')['type']);
    }

    public function testUnknownGivenModelFails(): void
    {
        foreach (['missing', '../cecil', '.hidden'] as $model) {
            try {
                $this->tester->execute(
                    ['path' => $this->tmpDir, '--name' => 'page.md', '--model' => $model],
                    ['interactive' => false, 'verbosity' => OutputInterface::VERBOSITY_DEBUG]
                );
                self::fail('A RuntimeException should have been thrown.');
            } catch (RuntimeException $e) {
                self::assertMatchesRegularExpression('/does not exist|Invalid model name/', $e->getMessage());
            } finally {
                putenv('CECIL_DEBUG');
            }
        }
        self::assertFileDoesNotExist($this->path('pages/page.md'));
    }

    public function testLegacyPlaceholdersAreDeprecated(): void
    {
        $this->fs->dumpFile($this->path('models/default.md'), "---\ntitle: \"%title%\"\ndate: %date%\n---\n");
        $this->execute('legacy.md');

        $frontmatter = $this->frontmatter('pages/legacy.md');
        self::assertSame('Legacy', $frontmatter['title']);
        self::assertStringContainsString('deprecated', $this->tester->getDisplay());
    }

    public function testUnknownVariableFails(): void
    {
        $this->fs->dumpFile($this->path('models/default.md'), "---\ntitle: {{ unknown }}\n---\n");

        // debug verbosity: the exception is rethrown instead of exiting
        try {
            $this->tester->execute(
                ['path' => $this->tmpDir, '--name' => 'broken.md'],
                ['interactive' => false, 'verbosity' => OutputInterface::VERBOSITY_DEBUG]
            );
            self::fail('A RuntimeException should have been thrown.');
        } catch (RuntimeException $e) {
            self::assertStringContainsString('Unable to render the "default" model', $e->getMessage());
        } finally {
            putenv('CECIL_DEBUG');
        }
        self::assertFileDoesNotExist($this->path('pages/broken.md'));
    }

    /**
     * @param array<string, mixed> $options
     */
    private function execute(string $name, array $options = []): void
    {
        $this->tester->execute(['path' => $this->tmpDir, '--name' => $name] + $options, ['interactive' => false]);
        $this->tester->assertCommandIsSuccessful();
    }

    /**
     * @return array<string, mixed>
     */
    private function frontmatter(string $file): array
    {
        $parts = explode("---\n", $this->read($file));

        return Yaml::parse($parts[1]);
    }

    private function read(string $file): string
    {
        return (string) file_get_contents($this->path($file));
    }

    private function path(string $file): string
    {
        return $this->tmpDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $file);
    }
}
