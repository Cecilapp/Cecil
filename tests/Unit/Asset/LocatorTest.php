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

namespace Cecil\Test\Unit\Asset;

use Cecil\Builder;
use Cecil\Asset\Locator;
use Cecil\Exception\RuntimeException;
use Cecil\Logger\PrintLogger;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;

class LocatorTest extends TestCase
{
    private string $root;

    private string $sourceDir;

    private string $destinationDir;

    private Filesystem $filesystem;

    protected function setUp(): void
    {
        $this->filesystem = new Filesystem();
        $this->root = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cecil-locator-test-' . uniqid('', true);
        $this->sourceDir = $this->root . DIRECTORY_SEPARATOR . 'source';
        $this->destinationDir = $this->root . DIRECTORY_SEPARATOR . 'destination';

        $this->filesystem->mkdir([
            $this->sourceDir,
            $this->destinationDir,
        ]);
    }

    protected function tearDown(): void
    {
        $this->filesystem->remove($this->root);
    }

    // --- buildPathFromUrl ---

    public function testBuildPathFromUrlBasic(): void
    {
        $result = Locator::buildPathFromUrl('https://example.com/style.css');
        self::assertStringContainsString('example.com', $result);
        self::assertStringEndsWith('.css', $result);
    }

    public function testBuildPathFromUrlOnlyDomain(): void
    {
        $result = Locator::buildPathFromUrl('https://example.com/');
        self::assertStringContainsString('example.com', $result);
        self::assertStringContainsString('index', $result);
    }

    public function testBuildPathFromUrlWithQuery(): void
    {
        $result = Locator::buildPathFromUrl('https://fonts.googleapis.com/css2?family=Roboto');
        self::assertStringContainsString('fonts.googleapis.com', $result);
    }

    public function testBuildPathFromUrlGoogleFontsHack(): void
    {
        // Google Fonts CSS URLs end with /css or /css2 — slugified to an extension-free path
        $result = Locator::buildPathFromUrl('https://fonts.googleapis.com/css?family=Roboto');
        self::assertStringEndsWith('.css', $result);
    }

    public function testBuildPathFromUrlWithLongQuery(): void
    {
        $url = 'https://cdn.example.com/v/t51/476101375_n.jpg?stp=dst-jpg_s100x100&' . str_repeat('param=' . str_repeat('x', 40) . '&', 10) . 'oe=6AC06BBB';
        $result = Locator::buildPathFromUrl($url);
        self::assertStringStartsWith('cdn.example.com/v/t51/476101375_n', $result);
        self::assertLessThanOrEqual(Locator::MAX_PATH_LENGTH, \strlen($result));
        self::assertStringEndsWith('-' . hash('xxh64', $url) . '.jpg', $result);
        // stable and unique
        self::assertSame($result, Locator::buildPathFromUrl($url));
        self::assertNotSame($result, Locator::buildPathFromUrl($url . '1'));
    }

    public function testBuildPathFromUrlInstagramCdn(): void
    {
        // real case from #2612 / #2615
        $url = 'https://scontent-cdg4-2.cdninstagram.com/v/t51.2885-19/46895304_480855602319062_7138451072921632768_n.jpg?stp=dst-jpg_s150x150_tt6&_nc_cat=105&_nc_map=urlgen_bucketless&ig_cache_key=GMIQYwLwtL3RvbUbAAAAAABU3XBJbkULAAAB1501500j-ccb7-5&ccb=7-5&_nc_sid=10d13b&oh=00_AfXyZ&oe=6AC06BBB';
        $result = Locator::buildPathFromUrl($url);
        self::assertSame(
            'scontent-cdg4-2.cdninstagram.com/v/t51.2885-19/46895304_480855602319062_7138451-' . hash('xxh64', $url) . '.jpg',
            $result
        );
        self::assertLessThanOrEqual(Locator::MAX_PATH_LENGTH, \strlen($result));
    }

    public function testBuildPathFromUrlWithLongDirectories(): void
    {
        $url = 'https://example.com/' . str_repeat(str_repeat('d', 40) . '/', 8) . 'image.png';
        $result = Locator::buildPathFromUrl($url);
        self::assertStringStartsWith('example.com/dddd', $result);
        self::assertLessThanOrEqual(Locator::MAX_PATH_LENGTH, \strlen($result));
        self::assertStringEndsWith('-' . hash('xxh64', $url) . '.png', $result);
        self::assertStringNotContainsString('/-', $result);
    }

    public function testBuildPathFromUrlWithLongSegment(): void
    {
        // a path segment longer than the file systems limit (255 characters)
        $url = 'https://example.com/' . str_repeat('s', 300) . '/file.js';
        $result = Locator::buildPathFromUrl($url);
        self::assertLessThanOrEqual(Locator::MAX_PATH_LENGTH, \strlen($result));
        self::assertStringEndsWith('.js', $result);
    }

    public function testBuildPathFromUrlWithLongExtension(): void
    {
        $url = 'https://example.com/' . str_repeat('a', 120) . '.' . str_repeat('e', 50);
        $result = Locator::buildPathFromUrl($url);
        self::assertLessThanOrEqual(Locator::MAX_PATH_LENGTH, \strlen($result));
        self::assertStringEndsWith('-' . hash('xxh64', $url), $result);
    }

    public function testBuildPathFromUrlShortPathUnchanged(): void
    {
        $url = 'https://cdnjs.cloudflare.com/ajax/libs/anchor-js/4.3.1/anchor.min.js';
        self::assertSame('cdnjs.cloudflare.com/ajax/libs/anchor-js/4.3.1/anchor.min.js', Locator::buildPathFromUrl($url));
    }

    public function testBuildPathFromUrlShortQueryUnchanged(): void
    {
        self::assertSame('fonts.googleapis.com/css2-family-roboto.css', Locator::buildPathFromUrl('https://fonts.googleapis.com/css2?family=Roboto'));
    }

    // --- buildLocalizedPath ---

    public function testBuildLocalizedPathBasic(): void
    {
        $result = Locator::buildLocalizedPath('style.css', 'fr');
        self::assertSame('style.fr.css', $result);
    }

    public function testBuildLocalizedPathWithDirectory(): void
    {
        $result = Locator::buildLocalizedPath('css/style.css', 'en');
        self::assertStringContainsString('style.en.css', $result);
        self::assertStringContainsString('css', $result);
    }

    public function testBuildLocalizedPathNullWhenNoLanguage(): void
    {
        $result = Locator::buildLocalizedPath('style.css', null);
        self::assertNull($result);
    }

    public function testBuildLocalizedPathNullWhenAlreadyLocalized(): void
    {
        $result = Locator::buildLocalizedPath('style.fr.css', 'fr');
        self::assertNull($result);
    }

    public function testBuildLocalizedPathNullWhenNoExtension(): void
    {
        $result = Locator::buildLocalizedPath('noextension', 'fr');
        self::assertNull($result);
    }

    // --- sanitize ---

    public function testSanitizeReplacesReservedChars(): void
    {
        $result = Locator::sanitize('file<name>:test');
        self::assertStringNotContainsString('<', $result);
        self::assertStringNotContainsString('>', $result);
        self::assertStringNotContainsString(':', $result);
    }

    public function testLocateFindsLocalizedFileInAssetsDirectory(): void
    {
        $this->filesystem->mkdir($this->sourceDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'css');
        file_put_contents($this->sourceDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'app.fr.css', 'body{}');

        $locator = new Locator($this->createBuilder());
        $result = $locator->locate('css/app.css', language: 'fr');

        self::assertSame('css/app.fr.css', $result['path']);
        self::assertFileExists($result['file']);
    }

    public function testLocateFallsBackToThemeAssetsThenStatic(): void
    {
        $themeName = 'my-theme';
        $themeAssetsDir = $this->sourceDir . DIRECTORY_SEPARATOR . 'themes' . DIRECTORY_SEPARATOR . $themeName . DIRECTORY_SEPARATOR . 'assets';
        $staticDir = $this->sourceDir . DIRECTORY_SEPARATOR . 'static';
        $this->filesystem->mkdir([$themeAssetsDir, $staticDir]);

        file_put_contents($themeAssetsDir . DIRECTORY_SEPARATOR . 'theme.css', 'theme');
        file_put_contents($staticDir . DIRECTORY_SEPARATOR . 'fallback.css', 'static');

        $locator = new Locator($this->createBuilder([
            'theme' => $themeName,
        ]));

        $fromTheme = $locator->locate('theme.css');
        self::assertSame('theme.css', $fromTheme['path']);
        self::assertStringContainsString('themes', $fromTheme['file']);

        $fromStatic = $locator->locate('fallback.css');
        self::assertSame('fallback.css', $fromStatic['path']);
        self::assertStringContainsString('static', $fromStatic['file']);
    }

    public function testLocateFallsBackToThemeStaticDirectory(): void
    {
        $themeName = 'my-theme';
        $themeStaticDir = $this->sourceDir . DIRECTORY_SEPARATOR . 'themes' . DIRECTORY_SEPARATOR . $themeName . DIRECTORY_SEPARATOR . 'static';
        $this->filesystem->mkdir($themeStaticDir);
        file_put_contents($themeStaticDir . DIRECTORY_SEPARATOR . 'theme-static.css', 'theme-static');

        $locator = new Locator($this->createBuilder([
            'theme' => $themeName,
        ]));

        $result = $locator->locate('theme-static.css');

        self::assertSame('theme-static.css', $result['path']);
        self::assertStringContainsString('themes', $result['file']);
        self::assertStringContainsString('static', $result['file']);
    }

    public function testLocateThrowsWhenFileCannotBeFound(): void
    {
        $locator = new Locator($this->createBuilder());

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Unable to locate file');

        $locator->locate('missing.css');
    }

    public function testLocateRemoteWithFallbackUsesFallbackPath(): void
    {
        $previousTimeout = \ini_get('default_socket_timeout');
        ini_set('default_socket_timeout', '1');

        try {
            $this->filesystem->mkdir($this->sourceDir . DIRECTORY_SEPARATOR . 'assets');
            file_put_contents($this->sourceDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'local.css', 'body{}');

            $locator = new Locator($this->createBuilder());
            $result = $locator->locate('http://127.0.0.1:9/style.css', 'local.css');

            self::assertSame('local.css', $result['path']);
            self::assertFileExists($result['file']);
        } finally {
            if ($previousTimeout !== false) {
                ini_set('default_socket_timeout', (string) $previousTimeout);
            }
        }
    }

    public function testLocateRemoteWithoutFallbackThrowsRuntimeException(): void
    {
        $previousTimeout = \ini_get('default_socket_timeout');
        ini_set('default_socket_timeout', '1');

        try {
            $locator = new Locator($this->createBuilder(['assets' => ['remote' => ['allowed_hosts' => ['127.0.0.1']]]]));

            $this->expectException(RuntimeException::class);
            $this->expectExceptionMessage('Unable to get content of remote file');

            $locator->locate('http://127.0.0.1:9/style.css');
        } finally {
            if ($previousTimeout !== false) {
                ini_set('default_socket_timeout', (string) $previousTimeout);
            }
        }
    }

    public function testLocateRemoteRejectsNonPublicHost(): void
    {
        $locator = new Locator($this->createBuilder());

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('non-public IP address');

        $locator->locate('http://169.254.169.254/latest/meta-data/iam/security-credentials/');
    }

    private function createBuilder(array $config = []): Builder
    {
        $builder = new Builder(array_merge([
            'baseurl' => 'https://example.com/',
        ], $config), new PrintLogger(Builder::VERBOSITY_VERBOSE));
        $builder->setSourceDir($this->sourceDir);
        $builder->setDestinationDir($this->destinationDir);

        return $builder;
    }
}
