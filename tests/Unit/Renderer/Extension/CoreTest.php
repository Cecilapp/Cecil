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

namespace Cecil\Test\Unit\Renderer\Extension;

use Cecil\Builder;
use Cecil\Cache;
use Cecil\Collection\Menu\Entry as MenuEntry;
use Cecil\Renderer\Extension\Core;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\Filesystem\Filesystem;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

class CoreTest extends TestCase
{
    /**
     * @return array<string, array{mixed, bool}>
     */
    public static function enabledProvider(): array
    {
        return [
            'true'                  => [true, true],
            'false'                 => [false, false],
            'null'                  => [null, false],
            'string'                => ['custom', true],
            'map without enabled'   => [['dir' => '.cache'], true],
            'map enabled'           => [['dir' => '.cache', 'enabled' => true], true],
            'map disabled'          => [['dir' => '.cache', 'enabled' => false], false],
            'map with enabled null' => [['enabled' => null], false],
            'list'                  => [['html', 'atom'], true],
        ];
    }

    #[DataProvider('enabledProvider')]
    public function testIsEnabled(mixed $value, bool $expected): void
    {
        self::assertSame($expected, (new Core(new Builder()))->isEnabled($value));
    }

    /**
     * @return array<string, array{mixed, bool}>
     */
    public static function externalProvider(): array
    {
        return [
            'null'                   => [null, false],
            'empty'                  => ['', false],
            'relative path'          => ['/about/', false],
            'page ID'                => ['about', false],
            'external URL'           => ['https://example.org/', true],
            'external URL uppercase' => ['HTTPS://example.org/', true],
            'protocol-relative'      => ['//example.org/x', true],
            'mailto'                 => ['mailto:contact@example.org', true],
            'tel'                    => ['tel:+33123456789', true],
            'baseurl'                => ['https://example.com', false],
            'URL of the site'        => ['https://example.com/about/', false],
            'baseurl as prefix only' => ['https://example.com.org/', true],
            'menu entry internal'    => [(new MenuEntry('about'))->setUrl('/about/'), false],
            'menu entry external'    => [(new MenuEntry('ext'))->setUrl('https://example.org/'), true],
        ];
    }

    #[DataProvider('externalProvider')]
    public function testIsExternal(mixed $value, bool $expected): void
    {
        self::assertSame($expected, (new Core(new Builder(['baseurl' => 'https://example.com/'])))->isExternal($value));
    }

    public function testEnabledTwigTestWithConfigBooleanShorthand(): void
    {
        $builder = new Builder(['cache' => false, 'optimize' => true]);
        $twig = new Environment(new ArrayLoader([
            'test' => '{{ cache is enabled ? "on" : "off" }}|{{ optimize is enabled ? "on" : "off" }}',
        ]));
        $twig->addExtension(new Core($builder));

        self::assertSame('off|on', $twig->render('test', [
            'cache'    => $builder->getConfig()->get('cache'),
            'optimize' => $builder->getConfig()->get('optimize'),
        ]));
    }

    public function testAbsoluteUrlsFilter(): void
    {
        $twig = new Environment(new ArrayLoader([
            'test' => '{{ content|absolute_urls }}',
        ]), ['autoescape' => 'html']);
        $twig->addExtension(new Core(new Builder(['baseurl' => 'https://example.com/'])));

        self::assertSame(
            '<p><a href="https://example.com/about/">About</a> <img src="https://example.com/a.png" srcset="https://example.com/a-320.png 320w, https://example.com/a-640.png 640w"> <a href="https://example.org/">Ext</a></p>',
            $twig->render('test', [
                'content' => '<p><a href="/about/">About</a> <img src="/a.png" srcset="/a-320.png 320w, /a-640.png 640w"> <a href="https://example.org/">Ext</a></p>',
            ])
        );
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function assetFiltersProvider(): array
    {
        return [
            'minify CSS'  => ['minifyCss', 'css', 'a { color: red; }'],
            'minify JS'   => ['minifyJs', 'js', 'const answer = 42;'],
            'SCSS to CSS' => ['scssToCss', 'css', '$color: red; a { color: $color; }'],
        ];
    }

    #[DataProvider('assetFiltersProvider')]
    public function testAssetFiltersReuseCachedResults(string $filter, string $name, string $input): void
    {
        $destinationDir = $this->createTempDir();

        try {
            $core = new Core((new Builder())->setDestinationDir($destinationDir));
            $result = $core->$filter($input);

            self::assertNotSame($input, $result);
            self::assertSame($result, $core->$filter($input));
        } finally {
            (new Filesystem())->remove($destinationDir);
        }
    }

    #[DataProvider('assetFiltersProvider')]
    public function testAssetFiltersRecomputeExpiredCachedResults(string $filter, string $name, string $input): void
    {
        $destinationDir = $this->createTempDir();
        $referenceDir = $this->createTempDir();

        try {
            $builder = (new Builder())->setDestinationDir($destinationDir);
            // an expired entry exists for this input
            $cache = new Cache($builder, 'assets');
            self::assertTrue($cache->set($cache->createKey($input, name: $name), 'stale', -1));

            $expected = (new Core((new Builder())->setDestinationDir($referenceDir)))->$filter($input);
            self::assertNotSame($input, $expected);

            // the result is computed again, instead of returning the raw input
            self::assertSame($expected, (new Core($builder))->$filter($input));
        } finally {
            (new Filesystem())->remove([$destinationDir, $referenceDir]);
        }
    }

    public function testAssetIsCreatedOnceAndReturnedAsAClone(): void
    {
        $sourceDir = $this->createTempDir();
        $destinationDir = $this->createTempDir();
        (new Filesystem())->dumpFile($sourceDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'style.css', 'a { color: red; }');

        try {
            $builder = (new Builder())->setSourceDir($sourceDir)->setDestinationDir($destinationDir);
            $core = new Core($builder);

            $first = $core->asset('style.css');
            $path = $first['path'];
            $second = $core->asset('style.css');
            self::assertNotSame($first, $second);
            self::assertSame($path, $second['path']);
            self::assertSame(['hits' => 1, 'misses' => 1], array_intersect_key($builder->getAssetRegistryStats(), ['hits' => 0, 'misses' => 0]));

            // changing a returned asset doesn't change the next ones
            $first['path'] = '/changed.css';
            self::assertSame($path, $core->asset('style.css')['path']);

            // other options: another asset
            self::assertSame('/style.css', $core->asset('style.css', ['fingerprint' => false])['path']);
            self::assertSame(2, $builder->getAssetRegistryStats()['misses']);
        } finally {
            (new Filesystem())->remove([$sourceDir, $destinationDir]);
        }
    }

    public function testAssetChangedBetweenTwoBuildsIsCreatedAgain(): void
    {
        $sourceDir = $this->createTempDir();
        $destinationDir = $this->createTempDir();
        $file = $sourceDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'style.css';
        (new Filesystem())->dumpFile($file, 'a { color: red; }');

        try {
            $builder = (new Builder(['baseurl' => 'https://example.com/'], new NullLogger()))
                ->setSourceDir($sourceDir)
                ->setDestinationDir($destinationDir);
            $core = new Core($builder);
            $first = $core->asset('style.css');

            // the stylesheet is changed, then the site is built again with the same builder
            (new Filesystem())->dumpFile($file, 'a { color: blue; }');
            $builder->build(['dry-run' => true]);

            $second = $core->asset('style.css');
            self::assertNotSame($first['hash'], $second['hash']);
            self::assertNotSame($first['path'], $second['path']);
        } finally {
            (new Filesystem())->remove([$sourceDir, $destinationDir]);
        }
    }

    private function createTempDir(): string
    {
        $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cecil-core-test-' . uniqid('', true);
        (new Filesystem())->mkdir($dir);

        return $dir;
    }
}
