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

use Cecil\Asset;
use Cecil\Builder;
use Cecil\Cache;
use Cecil\Collection\Page\Collection as PagesCollection;
use Cecil\Config;
use Cecil\Exception\RuntimeException;
use Cecil\Logger\PrintLogger;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;

class AssetTest extends TestCase
{
    private string $root;

    private string $sourceDir;

    private string $destinationDir;

    private Filesystem $filesystem;

    protected function setUp(): void
    {
        $this->filesystem = new Filesystem();
        $this->root = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cecil-asset-test-' . uniqid('', true);
        $this->sourceDir = $this->root . DIRECTORY_SEPARATOR . 'source';
        $this->destinationDir = $this->root . DIRECTORY_SEPARATOR . 'destination';
        $this->filesystem->mkdir([$this->sourceDir, $this->destinationDir]);
    }

    protected function tearDown(): void
    {
        self::setBuildId(null);
        $this->filesystem->remove($this->root);
    }

    private static function setBuildId(?string $id): void
    {
        \Closure::bind(static function (?string $id): void {
            self::$buildId = $id;
        }, null, Builder::class)($id);
    }

    public function testArrayAccessMethodsManipulateData(): void
    {
        ['asset' => $asset] = $this->createTestAsset();

        $asset['foo'] = 'bar';
        self::assertTrue(isset($asset['foo']));
        self::assertSame('bar', $asset['foo']);

        unset($asset['foo']);
        self::assertFalse(isset($asset['foo']));
        self::assertNull($asset['foo']);
    }

    public function testContentIsLoadedOnDemandFromCacheContentFile(): void
    {
        ['asset' => $asset, 'cache' => $cache] = $this->createTestAsset([
            'path' => '/styles/lazy.css',
        ]);
        unset($asset['content']); // simulates an asset retrieved from cache, without content

        self::assertFalse(isset($asset['content']));
        self::assertNull($asset['content']);

        $this->filesystem->dumpFile($cache->getContentFile('/styles/lazy.css'), 'a{b:c;}');

        self::assertTrue(isset($asset['content']));
        self::assertSame('a{b:c;}', $asset['content']);
        self::assertSame('data:text/plain;base64,' . base64_encode('a{b:c;}'), $asset->dataurl());
    }

    public function testSaveReturnsEarlyWhenAssetIsMissing(): void
    {
        ['asset' => $asset, 'builder' => $builder] = $this->createTestAsset([
            'missing' => true,
            'path' => '/styles/missing.css',
        ]);

        $asset->save();

        self::assertSame([], $builder->getAssetsList());
    }

    public function testSaveThrowsWhenPathIsMissing(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'missing' => false,
            'path' => '',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('missing path');

        $asset->save();
    }

    public function testSaveAddsAssetWhenContentFileAlreadyExists(): void
    {
        ['asset' => $asset, 'builder' => $builder, 'cache' => $cache] = $this->createTestAsset([
            'path' => '/styles/app.css',
            'content' => 'body{}',
        ]);

        $contentFile = $cache->getContentFile('/styles/app.css');
        $this->filesystem->dumpFile($contentFile, 'body{}');

        $asset->save();

        self::assertSame(['/styles/app.css'], $builder->getAssetsList());
    }

    public function testSaveRebuildsMissingContentCacheFileWhenContentIsAvailable(): void
    {
        ['asset' => $asset, 'builder' => $builder, 'cache' => $cache] = $this->createTestAsset([
            'path' => '/styles/rebuild.css',
            'content' => 'a{b:c;}',
        ]);

        $contentFile = $cache->getContentFile('/styles/rebuild.css');
        $this->filesystem->remove($contentFile);

        $asset->save();

        self::assertFileExists($contentFile);
        self::assertSame(['/styles/rebuild.css'], $builder->getAssetsList());
    }

    public function testSaveSkipsAssetWhenContentCacheFileCannotBeRebuilt(): void
    {
        ['asset' => $asset, 'builder' => $builder, 'cache' => $cache] = $this->createTestAsset([
            'path' => '/styles/skip.css',
            'content' => '',
        ]);

        $contentFile = $cache->getContentFile('/styles/skip.css');
        $this->filesystem->remove($contentFile);

        $asset->save();

        self::assertFileDoesNotExist($contentFile);
        self::assertSame([], $builder->getAssetsList());
    }

    public function testDataurlAndIntegrityHelpers(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'type' => 'text',
            'subtype' => 'text/plain',
            'content' => 'hello',
        ]);

        self::assertSame('data:text/plain;base64,aGVsbG8=', $asset->dataurl());
        self::assertStringStartsWith('sha384-', $asset->integrity());
        self::assertStringStartsWith('sha256-', $asset->integrity('sha256'));
    }

    public function testToStringReturnsAssetPathByDefault(): void
    {
        ['asset' => $asset, 'cache' => $cache] = $this->createTestAsset([
            'path' => '/css/site.css',
            'content' => 'body{color:black;}',
        ]);
        $this->filesystem->dumpFile($cache->getContentFile('/css/site.css'), 'body{color:black;}');

        self::assertSame('/css/site.css', (string) $asset);
    }

    public function testToStringPrefixesPathWithBaseurlPath(): void
    {
        ['asset' => $asset, 'cache' => $cache] = $this->createTestAsset([
            'path' => '/css/site.css',
            'content' => 'body{color:black;}',
        ], [
            'baseurl' => 'https://example.test/base/',
        ]);
        $this->filesystem->dumpFile($cache->getContentFile('/css/site.css'), 'body{color:black;}');

        self::assertSame('/base/css/site.css', (string) $asset);
    }

    public function testToStringReturnsCanonicalUrlWhenEnabled(): void
    {
        ['asset' => $asset, 'cache' => $cache] = $this->createTestAsset([
            'path' => '/css/site.css',
            'content' => 'body{color:black;}',
        ], [
            'canonicalurl' => true,
            'baseurl' => 'https://example.test/base/',
        ]);
        $this->filesystem->dumpFile($cache->getContentFile('/css/site.css'), 'body{color:black;}');

        self::assertSame('https://example.test/base/css/site.css', (string) $asset);
    }

    public function testToStringReturnsImageCdnUrlWhenEnabledForSvg(): void
    {
        ['asset' => $asset, 'cache' => $cache] = $this->createTestAsset([
            'path' => '/img/logo.svg',
            'type' => 'image',
            'ext' => 'svg',
            'subtype' => 'image/svg+xml',
            'width' => 120,
            'height' => 60,
            'content' => '<svg width="120" height="60" xmlns="http://www.w3.org/2000/svg"/>',
        ], [
            'assets' => [
                'images' => [
                    'quality' => 80,
                    'cdn' => [
                        'enabled' => true,
                        'svg' => true,
                        'remote' => false,
                        'account' => 'demo-account',
                        'canonical' => true,
                        'url' => 'https://cdn.example/%account%/%image_url%?w=%width%&q=%quality%&f=%format%',
                    ],
                ],
            ],
        ]);
        $this->filesystem->dumpFile($cache->getContentFile('/img/logo.svg'), $asset['content']);

        $url = (string) $asset;

        self::assertStringStartsWith('https://cdn.example/demo-account/', $url);
        self::assertStringContainsString('w=120', $url);
        self::assertStringContainsString('q=80', $url);
        self::assertStringContainsString('f=svg', $url);
    }

    public function testConvertAndFormatsThrowForNonImageAsset(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/scripts/app.js',
            'type' => 'text',
            'ext' => 'js',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('not an image');

        $asset->convert('webp');
    }

    public function testConvertReturnsUpdatedCloneWhenImageHandledByCdn(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/img/photo.png',
            'type' => 'image',
            'ext' => 'png',
            'subtype' => 'image/png',
            'url' => 'https://example.com/photo.png',
        ], [
            'assets' => [
                'images' => [
                    'cdn' => [
                        'enabled' => true,
                        'remote' => true,
                    ],
                ],
            ],
        ]);

        $converted = $asset->convert('webp', 42);

        self::assertNotSame($asset, $converted);
        self::assertSame('webp', $converted['ext']);
        self::assertSame('image/webp', $converted['subtype']);
        self::assertSame('/img/photo.png', $converted['path']);
        self::assertSame('/img/photo.png', $asset['path']);
    }

    public function testWebpAndAvifDelegateToConvertAndThrowForNonImage(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/scripts/app.js',
            'type' => 'text',
            'ext' => 'js',
        ]);

        try {
            $asset->webp();
            self::fail('Expected exception for webp conversion.');
        } catch (RuntimeException $e) {
            self::assertStringContainsString('not an image', $e->getMessage());
        }

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('not an image');

        $asset->avif();
    }

    public function testGetWidthAndHeightReturnNullForUnsupportedType(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'type' => 'text',
        ]);

        self::assertNull($asset->getWidth());
        self::assertNull($asset->getHeight());
    }

    public function testGetWidthThrowsOnInvalidImageContent(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/img/invalid.png',
            'type' => 'image',
            'ext' => 'png',
            'subtype' => 'image/png',
            'content' => 'invalid-image-content',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Unable to get width');

        $asset->getWidth();
    }

    public function testGetHeightThrowsOnInvalidImageContent(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/img/invalid.png',
            'type' => 'image',
            'ext' => 'png',
            'subtype' => 'image/png',
            'content' => 'invalid-image-content',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Unable to get height');

        $asset->getHeight();
    }

    public function testGetWidthAndHeightFromSvgAttributes(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/img/vector.svg',
            'type' => 'image',
            'ext' => 'svg',
            'subtype' => 'image/svg+xml',
            'content' => '<svg width="321" height="123" xmlns="http://www.w3.org/2000/svg"></svg>',
        ]);

        self::assertSame(321, $asset->getWidth());
        self::assertSame(123, $asset->getHeight());
    }

    public function testGetVideoThrowsForNonVideoAsset(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/img/logo.svg',
            'type' => 'image',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Unable to get video infos');

        $asset->getVideo();
    }

    public function testGetAudioThrowsWhenFileIsInvalid(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/audio/test.mp3',
            'type' => 'audio',
            'file' => $this->root . DIRECTORY_SEPARATOR . 'missing.mp3',
        ]);

        $this->expectException(\Throwable::class);

        $asset->getAudio();
    }

    public function testIsImageInCdnForSvgAndRemoteCases(): void
    {
        ['asset' => $svgAsset] = $this->createTestAsset([
            'type' => 'image',
            'ext' => 'svg',
            'subtype' => 'image/svg+xml',
            'url' => null,
        ], [
            'assets' => [
                'images' => [
                    'cdn' => [
                        'enabled' => true,
                        'svg' => true,
                        'remote' => false,
                    ],
                ],
            ],
        ]);
        self::assertTrue($svgAsset->isImageInCdn());

        ['asset' => $remoteAsset] = $this->createTestAsset([
            'type' => 'image',
            'ext' => 'png',
            'subtype' => 'image/png',
            'url' => 'https://example.com/a.png',
        ], [
            'assets' => [
                'images' => [
                    'cdn' => [
                        'enabled' => true,
                        'remote' => true,
                    ],
                ],
            ],
        ]);
        self::assertTrue($remoteAsset->isImageInCdn());

        // remote image is not sent to the CDN when the CDN is disabled
        ['asset' => $remoteAssetCdnDisabled] = $this->createTestAsset([
            'type' => 'image',
            'ext' => 'png',
            'subtype' => 'image/png',
            'url' => 'https://example.com/a.png',
        ], [
            'assets' => [
                'images' => [
                    'cdn' => [
                        'enabled' => false,
                        'remote' => true,
                    ],
                ],
            ],
        ]);
        self::assertFalse($remoteAssetCdnDisabled->isImageInCdn());

        // remote image is not sent to the CDN when `remote` is disabled
        ['asset' => $remoteAssetNotAllowed] = $this->createTestAsset([
            'type' => 'image',
            'ext' => 'png',
            'subtype' => 'image/png',
            'url' => 'https://example.com/a.png',
        ], [
            'assets' => [
                'images' => [
                    'cdn' => [
                        'enabled' => true,
                        'remote' => false,
                    ],
                ],
            ],
        ]);
        self::assertFalse($remoteAssetNotAllowed->isImageInCdn());

        // SVG image is not sent to the CDN when `svg` is disabled
        ['asset' => $svgAssetNotAllowed] = $this->createTestAsset([
            'type' => 'image',
            'ext' => 'svg',
            'subtype' => 'image/svg+xml',
            'url' => null,
        ], [
            'assets' => [
                'images' => [
                    'cdn' => [
                        'enabled' => true,
                        'svg' => false,
                    ],
                ],
            ],
        ]);
        self::assertFalse($svgAssetNotAllowed->isImageInCdn());

        // local raster image is sent to the CDN when the CDN is enabled
        ['asset' => $localPng] = $this->createTestAsset([
            'type' => 'image',
            'ext' => 'png',
            'subtype' => 'image/png',
            'url' => null,
        ], [
            'assets' => [
                'images' => [
                    'cdn' => [
                        'enabled' => true,
                        'svg' => false,
                        'remote' => false,
                    ],
                ],
            ],
        ]);
        self::assertTrue($localPng->isImageInCdn());

        // local raster image is not sent to the CDN when the CDN is disabled
        ['asset' => $localPngCdnDisabled] = $this->createTestAsset([
            'type' => 'image',
            'ext' => 'png',
            'subtype' => 'image/png',
            'url' => null,
        ], [
            'assets' => [
                'images' => [
                    'cdn' => [
                        'enabled' => false,
                    ],
                ],
            ],
        ]);
        self::assertFalse($localPngCdnDisabled->isImageInCdn());
    }

    public function testResizeReturnsSameAssetForShortCircuitConditions(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/img/photo.png',
            'type' => 'image',
            'ext' => 'png',
            'subtype' => 'image/png',
            'width' => 400,
            'height' => 200,
        ]);

        self::assertSame($asset, $asset->resize());
        self::assertSame($asset, $asset->resize(400, 200));
        self::assertSame($asset, $asset->resize(450, null));
        self::assertSame($asset, $asset->resize(null, 250));
    }

    public function testResizeReturnsComputedDimensionsWhenHandledByCdn(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/img/photo.png',
            'type' => 'image',
            'ext' => 'png',
            'subtype' => 'image/png',
            'url' => 'https://example.com/photo.png',
            'width' => 400,
            'height' => 200,
        ], [
            'assets' => [
                'images' => [
                    'cdn' => [
                        'enabled' => true,
                        'remote' => true,
                    ],
                ],
            ],
        ]);

        $resizedByWidth = $asset->resize(100, null);
        self::assertSame(100, $resizedByWidth['width']);
        self::assertEquals(50, $resizedByWidth['height']);

        $resizedByHeight = $asset->resize(null, 50);
        self::assertEquals(100, $resizedByHeight['width']);
        self::assertSame(50, $resizedByHeight['height']);
    }

    public function testFingerprintUpdatesPathWithContentHash(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/css/site.css',
            'ext' => 'css',
            'content' => 'body { color: red; }',
        ]);

        $result = $asset->fingerprint();

        self::assertSame($asset, $result);
        self::assertMatchesRegularExpression('#^/css/site\.[a-f0-9]+\.css$#', $asset['path']);
    }

    public function testCompileTransformsScssToCss(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/css/site.scss',
            'file' => $this->sourceDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'site.scss',
            'ext' => 'scss',
            'type' => 'text',
            'subtype' => 'text/x-scss',
            'content' => '$color: red; body { color: $color; }',
        ]);

        $asset->compile();

        self::assertSame('/css/site.css', $asset['path']);
        self::assertSame('css', $asset['ext']);
        self::assertSame('text/css', $asset['subtype']);
        self::assertStringContainsString('body', $asset['content']);
    }

    public function testMinifyTransformsCssContent(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/css/site.css',
            'ext' => 'css',
            'type' => 'text',
            'subtype' => 'text/css',
            'content' => "body {\n    color: red;\n}\n",
            'size' => 0,
        ]);

        $asset->minify();

        self::assertSame('body{color:red}', trim((string) $asset['content']));
        self::assertGreaterThan(0, $asset['size']);
    }

    public function testMinifyCompilesScssBeforeMinifying(): void
    {
        ['asset' => $asset] = $this->createTestAsset([
            'path' => '/css/site.scss',
            'file' => $this->sourceDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'site.scss',
            'ext' => 'scss',
            'type' => 'text',
            'subtype' => 'text/x-scss',
            'content' => '$color: red; body { color: $color; }',
            'size' => 0,
        ]);

        $asset->minify();

        self::assertSame('/css/site.css', $asset['path']);
        self::assertSame('css', $asset['ext']);
        self::assertSame('text/css', $asset['subtype']);
        self::assertSame('body{color:red}', trim((string) $asset['content']));
    }

    public function testBundlesWithDefaultFilenameAndDifferentContentCoexistInCache(): void
    {
        $assetsDir = $this->sourceDir . DIRECTORY_SEPARATOR . 'assets';
        $this->filesystem->dumpFile($assetsDir . DIRECTORY_SEPARATOR . 'a.css', '.a{color:red}');
        $this->filesystem->dumpFile($assetsDir . DIRECTORY_SEPARATOR . 'b.css', '.b{color:blue}');
        $this->filesystem->dumpFile($assetsDir . DIRECTORY_SEPARATOR . 'styles.css', '.s{color:green}');

        $builder = new Builder([
            'baseurl' => 'https://example.com/',
            'assets'  => ['fingerprint' => true, 'minify' => false],
        ], new PrintLogger(Builder::VERBOSITY_VERBOSE));
        $builder->setSourceDir($this->sourceDir);
        $builder->setDestinationDir($this->destinationDir);
        $builder->setPages(new PagesCollection('pages'));
        $cache = new Cache($builder, 'assets');
        self::setBuildId('test');

        // same bundle used on several pages, interleaved with another bundle
        $bundles = [
            ['a.css', 'styles.css'],
            ['a.css', 'b.css', 'styles.css'],
            ['a.css', 'styles.css'],
            ['a.css', 'b.css', 'styles.css'],
        ];
        $paths = [];
        foreach ($bundles as $files) {
            $asset = new Asset($builder, $files);
            $asset->save();
            $paths[implode(',', $files)] = $asset['path'];
            self::assertSame(
                implode("\n", array_map(fn ($file) => file_get_contents($assetsDir . DIRECTORY_SEPARATOR . $file), $files)),
                $asset['content']
            );
        }

        self::assertCount(2, array_unique($paths));
        foreach ($paths as $path) {
            self::assertMatchesRegularExpression('#^/styles\.[a-f0-9]+\.css$#', $path);
        }
        self::assertSame(array_values($paths), $builder->getAssetsList());
        foreach ($builder->getAssetsList() as $path) {
            self::assertFileExists($cache->getContentFile($path));
        }
    }

    public function testBundleSeparatesFilesWithLineBreakAndDropsSourceMappingUrl(): void
    {
        $assetsDir = $this->sourceDir . DIRECTORY_SEPARATOR . 'assets';
        // files ending with a line comment, without final newline
        $this->filesystem->dumpFile($assetsDir . '/js/a.js', "var a = 1;\n//# sourceMappingURL=a.js.map");
        $this->filesystem->dumpFile($assetsDir . '/js/b.js', "/*\n * License of b\n */\nvar b = 2;\n");
        $this->filesystem->dumpFile($assetsDir . '/css/a.css', ".a{color:red}\n/*# sourceMappingURL=a.css.map */");
        $this->filesystem->dumpFile($assetsDir . '/css/b.css', '.b{color:blue}');
        $this->filesystem->dumpFile($assetsDir . '/css/c.css', '.c{color:green}');

        $builder = new Builder([
            'baseurl' => 'https://example.com/',
        ], new PrintLogger(Builder::VERBOSITY_VERBOSE));
        $builder->setSourceDir($this->sourceDir);
        $builder->setDestinationDir($this->destinationDir);
        $builder->setPages(new PagesCollection('pages'));
        self::setBuildId('test');

        // JavaScript bundle, not minified
        $js = new Asset($builder, ['js/a.js', 'js/b.js'], ['filename' => 'js/bundle.js', 'minify' => false, 'fingerprint' => false]);
        self::assertSame("var a = 1;\n;\n/*\n * License of b\n */\nvar b = 2;\n", $js['content']);

        // JavaScript bundle, minified
        $jsMin = new Asset($builder, ['js/a.js', 'js/b.js'], ['filename' => 'js/bundle-min.js', 'minify' => true, 'fingerprint' => false]);
        self::assertStringNotContainsString('sourceMappingURL', (string) $jsMin['content']);
        self::assertStringNotContainsString('License of b', (string) $jsMin['content']);
        self::assertStringContainsString('var b=2', (string) $jsMin['content']);

        // JavaScript bundle: a file without final semicolon followed by a file starting with "("
        $this->filesystem->dumpFile($assetsDir . '/js/c.js', 'var c = 3');
        $this->filesystem->dumpFile($assetsDir . '/js/d.js', "(function () { c = 4; })();\n");
        $jsAsi = new Asset($builder, ['js/c.js', 'js/d.js'], ['filename' => 'js/bundle-asi.js', 'minify' => false, 'fingerprint' => false]);
        self::assertSame("var c = 3\n;\n(function () { c = 4; })();\n", $jsAsi['content']);
        $jsAsiMin = new Asset($builder, ['js/c.js', 'js/d.js'], ['filename' => 'js/bundle-asi-min.js', 'minify' => true, 'fingerprint' => false]);
        self::assertSame('var c=3;(function(){c=4})()', trim((string) $jsAsiMin['content']));

        // CSS bundles
        $css = new Asset($builder, ['css/a.css', 'css/b.css', 'css/c.css'], ['filename' => 'css/bundle.css', 'minify' => false, 'fingerprint' => false]);
        self::assertSame(".a{color:red}\n.b{color:blue}\n.c{color:green}", $css['content']);

        // a single file is left unchanged
        $single = new Asset($builder, 'js/a.js', ['minify' => false, 'fingerprint' => false]);
        self::assertSame("var a = 1;\n//# sourceMappingURL=a.js.map", $single['content']);
    }

    /**
     * @see https://github.com/Cecilapp/Cecil/issues/2611
     */
    #[DataProvider('resizeCroppedImageOrderProvider')]
    public function testResizeCroppedImageDoesNotCollideWithResizedOriginal(bool $originalFirst): void
    {
        $assetsDir = $this->sourceDir . DIRECTORY_SEPARATOR . 'assets';
        $this->filesystem->mkdir($assetsDir);
        $image = imagecreatetruecolor(800, 532);
        imagejpeg($image, $assetsDir . DIRECTORY_SEPARATOR . 'image.jpg');

        $builder = new Builder([
            'baseurl' => 'https://example.com/',
        ], new PrintLogger(Builder::VERBOSITY_VERBOSE));
        $builder->setSourceDir($this->sourceDir);
        $builder->setDestinationDir($this->destinationDir);
        $builder->setPages(new PagesCollection('pages'));
        self::setBuildId('test');

        $original = new Asset($builder, 'image.jpg', ['fingerprint' => false]);
        $square = $original->resize(532, 532);
        self::assertSame(532, $square['width']);
        self::assertSame(532, $square['height']);

        if ($originalFirst) {
            $originalResized = $original->resize(480);
            $squareResized = $square->resize(480);
        } else {
            $squareResized = $square->resize(480);
            $originalResized = $original->resize(480);
        }

        self::assertSame(480, $originalResized['width']);
        self::assertSame(319, $originalResized['height']);
        self::assertSame(480, $squareResized['width']);
        self::assertSame(480, $squareResized['height']);
        self::assertNotSame($originalResized['path'], $squareResized['path']);
        self::assertSame('/thumbnails/480x/image.jpg', $originalResized['path']);
        self::assertSame('/thumbnails/480x/532x532/image.jpg', $squareResized['path']);
        $cache = new Cache($builder, 'assets');
        self::assertNotSame(
            $cache->createKey($originalResized, tags: ['width' => 480]),
            $cache->createKey($squareResized, tags: ['width' => 480])
        );
    }

    /**
     * @return array<string, array{bool}>
     */
    public static function resizeCroppedImageOrderProvider(): array
    {
        return [
            'original resized first' => [true],
            'cropped resized first'  => [false],
        ];
    }

    public function testBundleOfJavaScriptAndCssFilesIsRejected(): void
    {
        $assetsDir = $this->sourceDir . DIRECTORY_SEPARATOR . 'assets';
        $this->filesystem->dumpFile($assetsDir . '/mixed/a.js', 'var a = 1;');
        $this->filesystem->dumpFile($assetsDir . '/mixed/b.css', '.b{color:blue}');

        $builder = new Builder([
            'baseurl' => 'https://example.com/',
        ], new PrintLogger(Builder::VERBOSITY_VERBOSE));
        $builder->setSourceDir($this->sourceDir);
        $builder->setDestinationDir($this->destinationDir);
        $builder->setPages(new PagesCollection('pages'));
        self::setBuildId('test');

        try {
            new Asset($builder, ['mixed/a.js', 'mixed/b.css'], ['filename' => 'mixed.js', 'minify' => false, 'fingerprint' => false]);
            self::fail('A bundle of JavaScript and CSS files must be rejected.');
        } catch (RuntimeException $e) {
            self::assertSame('Unable to handle asset "mixed/b.css".', $e->getMessage());
            self::assertInstanceOf(RuntimeException::class, $e->getPrevious());
            self::assertSame('Asset bundle type error (css != js).', $e->getPrevious()->getMessage());
        }
    }

    public function testContentIsAvailableOnSubsequentBuildsWhenNotFingerprinted(): void
    {
        $assetsDir = $this->sourceDir . DIRECTORY_SEPARATOR . 'assets';
        $this->filesystem->dumpFile($assetsDir . DIRECTORY_SEPARATOR . 'latest.yml', 'version: 1.0.0');

        $builder = new Builder([
            'baseurl' => 'https://example.com/',
        ], new PrintLogger(Builder::VERBOSITY_VERBOSE));
        $builder->setSourceDir($this->sourceDir);
        $builder->setDestinationDir($this->destinationDir);
        $builder->setPages(new PagesCollection('pages'));

        // each build has its own ID: the "locate" cache entry is recreated (and the previous one pruned) every time,
        // while the processed entry, sharing the same (not fingerprinted) path, is reused from cache
        foreach (['build-1', 'build-2', 'build-3'] as $buildId) {
            self::setBuildId($buildId);
            $asset = new Asset($builder, 'latest.yml', ['fingerprint' => false, 'minify' => false]);

            self::assertSame('/latest.yml', $asset['path']);
            self::assertTrue(isset($asset['content']), \sprintf('Content is not available during "%s".', $buildId));
            self::assertSame('version: 1.0.0', $asset['content']);
        }
    }

    public function testStaticHelpersDelegateToLocator(): void
    {
        self::assertSame(
            \Cecil\Asset\Locator::buildPathFromUrl('https://example.com/style.css'),
            Asset::buildPathFromUrl('https://example.com/style.css')
        );
        self::assertSame(
            \Cecil\Asset\Locator::sanitize('a<b>c'),
            Asset::sanitize('a<b>c')
        );
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $config
     *
     * @return array{asset: Asset, builder: Builder, cache: Cache}
     */
    private function createTestAsset(array $data = [], array $config = []): array
    {
        $builder = new Builder(array_merge([
            'baseurl' => 'https://example.com/',
        ], $config), new PrintLogger(Builder::VERBOSITY_VERBOSE));
        $builder->setSourceDir($this->sourceDir);
        $builder->setDestinationDir($this->destinationDir);
        $builder->setPages(new PagesCollection('pages'));
        $cache = new Cache($builder, 'assets');

        $asset = new class () extends Asset {
            public function __construct()
            {
            }

            public function seed(Builder $builder, Config $config, Cache $cache, array $data): void
            {
                $this->builder = $builder;
                $this->config = $config;
                $this->cache = $cache;
                $this->data = $data;
                $this->cacheTags = [];
            }
        };

        $asset->seed($builder, $builder->getConfig(), $cache, array_merge([
            'file' => '',
            'files' => [],
            'missing' => false,
            '_path' => '/asset',
            'path' => '/asset',
            'url' => null,
            'ext' => 'txt',
            'type' => 'text',
            'subtype' => 'text/plain',
            'size' => 0,
            'width' => null,
            'height' => null,
            'exif' => [],
            'duration' => null,
            'content' => 'content',
            'hash' => 'hash',
        ], $data));

        return [
            'asset' => $asset,
            'builder' => $builder,
            'cache' => $cache,
        ];
    }
}
