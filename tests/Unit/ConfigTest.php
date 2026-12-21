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

namespace Cecil\Test\Unit;

use Cecil\Config;
use Cecil\Exception\ConfigException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;

class ConfigTest extends TestCase
{
    private string $tmpDir;

    private Filesystem $filesystem;

    protected function setUp(): void
    {
        $this->filesystem = new Filesystem();
        $this->tmpDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cecil-config-test-' . uniqid('', true);
        $this->filesystem->mkdir($this->tmpDir);
    }

    protected function tearDown(): void
    {
        $this->filesystem->remove($this->tmpDir);
    }

    public function testEmptyCacheDirectoryIsRejectedWhenCacheIsEnabled(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('The cache directory (`cache.dir`) must not be empty when cache is enabled.');

        new Config([
            'cache' => [
                'dir' => '',
            ],
        ]);
    }

    public function testInvalidOutputFormatsStructureIsRejected(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('expects to be array');

        new Config([
            'output' => [
                'formats' => ['html'],
            ],
        ]);
    }

    public function testLoadFileThrowsWhenFileDoesNotExist(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('does not exist');

        Config::loadFile($this->tmpDir . DIRECTORY_SEPARATOR . 'missing.yml');
    }

    public function testLoadFileReturnsEmptyArrayWhenIgnoredAndMissing(): void
    {
        self::assertSame([], Config::loadFile($this->tmpDir . DIRECTORY_SEPARATOR . 'missing.yml', true));
    }

    public function testLoadFileThrowsOnInvalidYaml(): void
    {
        $file = $this->tmpDir . DIRECTORY_SEPARATOR . 'invalid.yml';
        file_put_contents($file, "title: [unterminated\n");

        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('parsing error');

        Config::loadFile($file);
    }

    public function testGetCachePathThrowsWhenCacheDirectoryIsUndefined(): void
    {
        $config = new Config([
            'cache' => [
                'enabled' => false,
                'dir' => '',
            ],
        ]);

        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('cache directory (`cache.dir`) is not defined');

        $config->getCachePath();
    }

    public function testGetThemeReturnsArrayWhenConfiguredAsString(): void
    {
        $config = new Config();
        $config->import([
            'theme' => 'cecil-theme',
        ]);

        self::assertSame(['cecil-theme'], $config->getTheme());
    }

    public function testGetAndHasUseLanguageSpecificConfiguration(): void
    {
        $config = new Config();
        $config->import([
            'language' => 'en',
            'title' => 'Global title',
            'languages' => [
                ['code' => 'en', 'locale' => 'en_US', 'config' => ['title' => 'English title']],
                ['code' => 'fr', 'locale' => 'fr_FR', 'config' => ['title' => 'Titre francais']],
            ],
        ]);

        self::assertTrue($config->has('title', 'fr'));
        self::assertSame('Titre francais', $config->get('title', 'fr'));
    }

    public function testGetReturnsDefaultConfigurationValueWhenFallbackIsDisabledAndNoLocalizedValue(): void
    {
        $config = new Config();
        $config->import([
            'language' => 'en',
            'title' => 'Global title',
            'languages' => [
                ['code' => 'en', 'locale' => 'en_US', 'config' => ['title' => 'English title']],
                ['code' => 'fr', 'locale' => 'fr_FR', 'config' => []],
            ],
        ]);

        self::assertSame('Site title', $config->get('title', 'fr', false));
    }

    public function testGetOutputFormatPropertyThrowsWhenPropertyIsUnknown(): void
    {
        $config = new Config();
        $config->import([]);

        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('Property "unknown" is not defined for format "html".');

        $config->getOutputFormatProperty('html', 'unknown');
    }

    public function testOutputFormatPropertyReturnsMediaType(): void
    {
        $config = new Config();
        $config->import([]);

        self::assertSame('text/html', $config->getOutputFormatProperty('html', 'mediatype'));
    }

    public function testGetOutputFormatPropertiesReturnsEachProperty(): void
    {
        $config = new Config();
        $config->import([]);

        self::assertSame(
            ['subpath' => null, 'filename' => 'index', 'extension' => 'html'],
            $config->getOutputFormatProperties('html', ['subpath', 'filename', 'extension'])
        );
        self::assertSame(['subpath' => 'amp'], $config->getOutputFormatProperties('amp', ['subpath']));
        self::assertSame(['mediatype' => null], $config->getOutputFormatProperties('unknown-format', ['mediatype']));

        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('Property "unknown" is not defined for format "html".');
        $config->getOutputFormatProperties('html', ['filename', 'unknown']);
    }

    public function testPathHelpersRespectConfiguredDirectories(): void
    {
        $source = $this->tmpDir . DIRECTORY_SEPARATOR . 'source';
        $destination = $this->tmpDir . DIRECTORY_SEPARATOR . 'destination';
        $this->filesystem->mkdir([$source, $destination]);

        $config = new Config();
        $config->setSourceDir($source);
        $config->setDestinationDir($destination);
        $config->import([]);

        self::assertStringEndsWith('pages', $config->getPagesPath());
        self::assertStringEndsWith('_site', $config->getOutputPath());
        self::assertStringEndsWith('data', $config->getDataPath());
        self::assertStringEndsWith('layouts', $config->getLayoutsPath());
        self::assertStringEndsWith('translations', $config->getTranslationsPath());
        self::assertStringEndsWith('themes', $config->getThemesPath());
        self::assertStringEndsWith('static', $config->getStaticPath());
        self::assertStringEndsWith('assets', $config->getAssetsPath());
        self::assertStringEndsWith('remote', $config->getAssetsRemotePath());
    }

    public function testAbsoluteCachePathCreatesCecilSubdirectory(): void
    {
        $source = $this->tmpDir . DIRECTORY_SEPARATOR . 'source';
        $destination = $this->tmpDir . DIRECTORY_SEPARATOR . 'destination';
        $absoluteCacheRoot = $this->tmpDir . DIRECTORY_SEPARATOR . 'cache-root';
        $this->filesystem->mkdir([$source, $destination, $absoluteCacheRoot]);

        $config = new Config();
        $config->setSourceDir($source);
        $config->setDestinationDir($destination);
        $config->import([
            'cache' => [
                'enabled' => true,
                'dir' => $absoluteCacheRoot,
            ],
        ]);

        $cachePath = $config->getCachePath();

        self::assertStringEndsWith('cache-root' . DIRECTORY_SEPARATOR . 'cecil', $cachePath);
        self::assertDirectoryExists($cachePath);
    }

    public function testLanguageHelpersReturnExpectedValues(): void
    {
        $config = new Config();
        $config->import([
            'language' => ['code' => 'en'],
            'languages' => [
                ['code' => 'en', 'locale' => 'en_US', 'name' => 'English'],
                ['code' => 'fr', 'locale' => 'fr_FR', 'name' => 'Francais'],
            ],
        ]);

        self::assertSame('en', $config->getLanguageDefault());
        self::assertSame(1, $config->getLanguageIndex('fr'));
        self::assertSame('fr_FR', $config->getLanguageProperty('locale', 'fr'));
        self::assertCount(2, $config->getLanguages());
    }

    public function testLanguageDefaultMustExistInLanguagesList(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('is not listed in "languages"');

        $config = new Config();
        $config->import([
            'language' => 'en',
            'languages' => [
                ['code' => 'fr', 'locale' => 'fr_FR'],
            ],
        ]);
        $config->getLanguages();
    }

    public function testSetSourceDirAndSetDestinationDirValidateDirectories(): void
    {
        $config = new Config();
        $missing = $this->tmpDir . DIRECTORY_SEPARATOR . 'missing-dir';

        try {
            $config->setSourceDir($missing);
            self::fail('Expected exception was not thrown for source dir.');
        } catch (\InvalidArgumentException $e) {
            self::assertStringContainsString('is not a valid source', $e->getMessage());
        }

        try {
            $config->setDestinationDir($missing);
            self::fail('Expected exception was not thrown for destination dir.');
        } catch (\InvalidArgumentException $e) {
            self::assertStringContainsString('is not a valid destination', $e->getMessage());
        }
    }

    public function testIsEnabledSupportsBooleanAndEnabledSubkey(): void
    {
        $config = new Config();
        $config->import([
            'featureA' => true,
            'featureB' => ['enabled' => true],
            'featureC' => ['enabled' => false],
            'featureD' => 'custom',
        ]);

        self::assertTrue($config->isEnabled('featureA'));
        self::assertTrue($config->isEnabled('featureB'));
        self::assertFalse($config->isEnabled('featureC'));
        self::assertTrue($config->isEnabled('featureD'));
        self::assertFalse($config->isEnabled('missingFeature'));
    }

    public function testIsEnabledMatchesTheReadingOfEachKey(): void
    {
        $config = new Config([
            'featureA' => true,
            'featureB' => ['enabled' => true],
            'featureC' => ['enabled' => false],
            'featureD' => 'custom',
            'featureE' => false,
            'featureF' => null,
            'featureG' => ['enabled' => 'yes'],
            'featureH' => ['enabled' => null],
            'featureI' => ['option' => 'value'],
            'featureJ' => [],
            'canonicalurl' => true,
            'languages' => [
                ['code' => 'en', 'name' => 'English', 'locale' => 'en_US'],
                ['code' => 'fr', 'name' => 'Français', 'locale' => 'fr_FR', 'config' => [
                    'canonicalurl' => false,
                    'pages' => ['body' => ['images' => ['lazy' => false], 'links' => ['embed' => ['enabled' => true]]]],
                ]],
            ],
        ]);
        // reading of the key, then of its `enabled` subkey, as `isEnabled()` did before being optimized
        $expected = function (string $key, ?string $language, bool $fallback) use ($config): bool {
            if ($config->has($key, $language, $fallback) && $config->get($key, $language, $fallback) === true) {
                return true;
            }
            if ($config->has("$key.enabled", $language, $fallback)) {
                return $config->get("$key.enabled", $language, $fallback) === true;
            }

            return $config->has($key, $language, $fallback) && $config->get($key, $language, $fallback) !== false;
        };
        $keys = [
            'featureA', 'featureB', 'featureC', 'featureD', 'featureE', 'featureF', 'featureG', 'featureH', 'featureI', 'featureJ',
            'missingFeature', 'featureD.enabled', 'canonicalurl', 'cache', 'language.prefix', 'pages.body.images.lazy',
            'pages.body.links.embed', 'assets.images.cdn', 'optimize',
        ];
        foreach ($keys as $key) {
            foreach ([null, 'en', 'fr'] as $language) {
                foreach ([true, false] as $fallback) {
                    self::assertSame(
                        $expected($key, $language, $fallback),
                        $config->isEnabled($key, $language, $fallback),
                        \sprintf('isEnabled("%s", %s, %s)', $key, var_export($language, true), var_export($fallback, true))
                    );
                }
            }
        }
    }

    public function testThemeHelpersAndMissingThemeValidation(): void
    {
        $source = $this->tmpDir . DIRECTORY_SEPARATOR . 'source';
        $destination = $this->tmpDir . DIRECTORY_SEPARATOR . 'destination';
        $this->filesystem->mkdir([$source, $destination]);

        $config = new Config();
        $config->setSourceDir($source);
        $config->setDestinationDir($destination);
        $config->import([]);

        self::assertNull($config->getTheme());
        self::assertFalse($config->hasTheme());

        $config->import(['theme' => 'missing-theme']);
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('Theme "missing-theme" not found');
        $config->hasTheme();
    }

    public function testCacheAndInternalPathsHelpers(): void
    {
        $source = $this->tmpDir . DIRECTORY_SEPARATOR . 'source';
        $destination = $this->tmpDir . DIRECTORY_SEPARATOR . 'destination';
        $this->filesystem->mkdir([$source, $destination]);

        $config = new Config();
        $config->setSourceDir($source);
        $config->setDestinationDir($destination);
        $config->import([]);

        self::assertStringEndsWith('templates', $config->getCacheTemplatesPath());
        self::assertStringEndsWith('translations', $config->getCacheTranslationsPath());
        self::assertStringEndsWith('assets', $config->getCacheAssetsPath());
        self::assertStringEndsWith('resources' . DIRECTORY_SEPARATOR . 'layouts', $config->getLayoutsInternalPath());
        self::assertStringEndsWith('resources' . DIRECTORY_SEPARATOR . 'translations', $config->getTranslationsInternalPath());
    }

    public function testLayoutSectionAndThemeDirPathHelpers(): void
    {
        $config = new Config();
        $config->import([
            'layouts' => [
                'sections' => [
                    'blog' => 'custom-blog',
                ],
            ],
        ]);

        self::assertSame('custom-blog', $config->getLayoutSection('blog'));
        self::assertSame('news', $config->getLayoutSection('news'));
        self::assertStringEndsWith('themes' . DIRECTORY_SEPARATOR . 'my-theme' . DIRECTORY_SEPARATOR . 'assets', $config->getThemeDirPath('my-theme', 'assets'));
    }

    public function testLanguageValidationErrorsAreRaised(): void
    {
        try {
            new Config([
                'language' => 'bad_code',
            ]);
            self::fail('Expected invalid language code exception.');
        } catch (ConfigException $e) {
            self::assertStringContainsString('Default language code', $e->getMessage());
        }

        try {
            new Config([
                'languages' => [
                    ['code' => 'en'],
                ],
            ]);
            self::fail('Expected missing locale exception.');
        } catch (ConfigException $e) {
            self::assertStringContainsString('locale', $e->getMessage());
            self::assertStringContainsString('is missing', $e->getMessage());
        }

        try {
            new Config([
                'languages' => [
                    ['code' => 'en', 'locale' => 'invalid-locale'],
                ],
            ]);
            self::fail('Expected invalid locale exception.');
        } catch (ConfigException $e) {
            self::assertStringContainsString('locale', $e->getMessage());
            self::assertStringContainsString('pattern', $e->getMessage());
        }
    }

    public function testDeprecatedOptionsRaiseDetailedErrors(): void
    {
        try {
            new Config([
                'frontmatter' => 'yaml',
            ]);
            self::fail('Expected deprecated move exception.');
        } catch (ConfigException $e) {
            self::assertStringContainsString('must be moved to', $e->getMessage());
            self::assertStringContainsString('pages:', $e->getMessage());
        }

        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('deprecated and must be removed');

        new Config([
            'assets' => [
                'remote' => [
                    'dir' => '/tmp',
                ],
            ],
        ]);
    }

    public function testDeprecatedOptionIsReportedBeforeSchemaValidation(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("Option `pages.frontmatter.format` must be moved to:\n  ```\n  pages:\n    frontmatter: yaml\n  ```");

        new Config(['pages' => ['frontmatter' => ['format' => 'yaml']]]);
    }

    public function testDeprecatedOptionsAreReportedAtOnceWithTheirSource(): void
    {
        try {
            (new Config())->import([
                'frontmatter' => 'yaml',
                'pagination'  => ['max' => 3],
                'pages'       => ['body' => ['format' => 'md']],
            ], Config::IMPORT_MERGE, '"cecil.yml"');
            self::fail('Expected deprecated options exception.');
        } catch (ConfigException $e) {
            self::assertStringContainsString('Deprecated configuration option(s) in "cecil.yml"', $e->getMessage());
            self::assertStringContainsString('Option `frontmatter` must be moved to', $e->getMessage());
            self::assertStringContainsString("pages:\n    pagination:\n      max: 3", $e->getMessage());
            self::assertStringContainsString('Option `pages.body.format` is deprecated and must be removed.', $e->getMessage());
        }
    }

    public function testDeprecatedOptionOfThemeIsReportedWithThemeName(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('Deprecated configuration option(s) in theme "hyde"');

        (new Config(['title' => 'Site']))->import(['paths' => []], Config::IMPORT_PRESERVE, 'theme "hyde"');
    }

    public function testDeprecatedEnvironmentVariableIsReportedWithNewName(): void
    {
        putenv('CECIL_PAGES_FRONTMATTER_FORMAT=yaml');

        try {
            $this->expectException(ConfigException::class);
            $this->expectExceptionMessage('Variable `CECIL_PAGES_FRONTMATTER_FORMAT` must be renamed to `CECIL_PAGES_FRONTMATTER`.');

            new Config([]);
        } finally {
            putenv('CECIL_PAGES_FRONTMATTER_FORMAT');
        }
    }

    public function testEnvironmentVariablesOverrideConfigurationAndCastBooleans(): void
    {
        putenv('CECIL_TITLE=Env Title');
        putenv('CECIL_CANONICALURL=true');

        try {
            $config = new Config();
            $config->import([]);

            self::assertSame('Env Title', $config->get('title'));
            self::assertTrue($config->get('canonicalurl'));
        } finally {
            putenv('CECIL_TITLE');
            putenv('CECIL_CANONICALURL');
        }
    }

    public function testExportContainsImportedValues(): void
    {
        $config = new Config();
        $config->import(['title' => 'Exported title']);

        $export = $config->export();

        self::assertIsArray($export);
        self::assertSame('Exported title', $export['title']);
    }

    public function testSourceAndDestinationFallbacksUseCurrentWorkingDirectory(): void
    {
        $config = new Config();

        self::assertSame(getcwd(), $config->getSourceDir());
        self::assertSame(getcwd(), $config->getDestinationDir());
    }

    public function testGetOutputFormatPropertyReturnsNullForUnknownFormat(): void
    {
        $config = new Config();
        $config->import([]);

        self::assertNull($config->getOutputFormatProperty('unknown-format', 'mediatype'));
    }

    public function testAssetsResponsiveHelpersReturnConfiguredValues(): void
    {
        $config = new Config();
        $config->import([]);

        self::assertNotEmpty($config->getAssetsImagesWidths());
        self::assertArrayHasKey('default', $config->getAssetsImagesSizes());
        self::assertNotEmpty($config->getAssetsImagesDensities());
    }

    public function testLanguageHelpersRaiseExceptionsForMissingValues(): void
    {
        try {
            new Config([
                'language' => [],
            ]);
            self::fail('Expected missing language.code exception.');
        } catch (ConfigException $e) {
            self::assertStringContainsString('There is no default "language" key.', $e->getMessage());
        }

        self::assertSame('fr', (new Config(['language' => ['code' => 'fr']]))->getLanguageDefault());

        $config = new Config();
        $config->import([]);

        try {
            $config->getLanguageIndex('zz');
            self::fail('Expected undefined language code exception.');
        } catch (ConfigException $e) {
            self::assertStringContainsString('is not defined', $e->getMessage());
        }

        try {
            $config->getLanguageProperty('unknown_property');
            self::fail('Expected missing language property exception.');
        } catch (ConfigException $e) {
            self::assertStringContainsString('Property "unknown_property" is not defined', $e->getMessage());
        }
    }

    public function testGetLanguagesFiltersDisabledEntries(): void
    {
        $config = new Config();
        $config->import([
            'language' => 'en',
            'languages' => [
                ['code' => 'en', 'locale' => 'en_US', 'enabled' => true],
                ['code' => 'fr', 'locale' => 'fr_FR', 'enabled' => false],
            ],
        ]);

        $languages = $config->getLanguages();

        self::assertCount(1, $languages);
        self::assertSame('en', $languages[0]['code']);
    }

    public function testHasThemeReturnsTrueWhenThemeConfigExists(): void
    {
        $source = $this->tmpDir . DIRECTORY_SEPARATOR . 'source';
        $destination = $this->tmpDir . DIRECTORY_SEPARATOR . 'destination';
        $themeDir = $source . DIRECTORY_SEPARATOR . 'themes' . DIRECTORY_SEPARATOR . 'existing-theme';
        $this->filesystem->mkdir([$source, $destination, $themeDir]);
        file_put_contents($themeDir . DIRECTORY_SEPARATOR . 'config.yml', "title: Theme\n");

        $config = new Config();
        $config->setSourceDir($source);
        $config->setDestinationDir($destination);
        $config->import(['theme' => 'existing-theme']);

        self::assertTrue($config->hasTheme());
    }

    public function testGetLayoutsPathsSkipsThemeWithoutLayoutsDirectory(): void
    {
        $source = $this->tmpDir . DIRECTORY_SEPARATOR . 'source';
        $destination = $this->tmpDir . DIRECTORY_SEPARATOR . 'destination';
        $themesDir = $source . DIRECTORY_SEPARATOR . 'themes';
        $this->filesystem->mkdir([$source, $destination, $themesDir . DIRECTORY_SEPARATOR . 'config-only', $themesDir . DIRECTORY_SEPARATOR . 'with-layouts' . DIRECTORY_SEPARATOR . 'layouts']);
        file_put_contents($themesDir . DIRECTORY_SEPARATOR . 'config-only' . DIRECTORY_SEPARATOR . 'config.yml', "title: Theme\n");

        $config = new Config();
        $config->setSourceDir($source);
        $config->setDestinationDir($destination);
        $config->import(['theme' => ['config-only', 'with-layouts']]);

        $paths = $config->getLayoutsPaths();

        self::assertContains($config->getThemeDirPath('with-layouts'), $paths);
        self::assertNotContains($config->getThemeDirPath('config-only'), $paths);
    }

    public function testHasWithLanguageAndFallbackDisabledUsesDefaultPresence(): void
    {
        $config = new Config();
        $config->import([
            'language' => 'en',
            'languages' => [
                ['code' => 'en', 'locale' => 'en_US', 'config' => []],
                ['code' => 'fr', 'locale' => 'fr_FR', 'config' => []],
            ],
        ]);

        self::assertTrue($config->has('title', 'fr', false));
    }

    public function testGetLanguagePropertyUsesDefaultLanguageWhenCodeIsNull(): void
    {
        $config = new Config();
        $config->import([]);

        self::assertSame('en_US', $config->getLanguageProperty('locale'));
    }

    public function testGetOutputFormatPropertyCanReturnArrayProperty(): void
    {
        $config = new Config();
        $config->import([]);

        $exclude = $config->getOutputFormatProperty('atom', 'exclude');

        self::assertIsArray($exclude);
        self::assertContains('redirect', $exclude);
    }

    public function testIsCacheDirIsAbsoluteReturnsFalseForRelativeCacheDir(): void
    {
        $config = new Config();
        $config->import([
            'cache' => [
                'dir' => '.cache',
            ],
        ]);

        self::assertFalse($config->isCacheDirIsAbsolute());
    }

    public function testGetCachePathUsesDestinationForRelativeCacheDirectory(): void
    {
        $source = $this->tmpDir . DIRECTORY_SEPARATOR . 'source';
        $destination = $this->tmpDir . DIRECTORY_SEPARATOR . 'destination';
        $this->filesystem->mkdir([$source, $destination]);

        $config = new Config();
        $config->setSourceDir($source);
        $config->setDestinationDir($destination);
        $config->import([
            'cache' => [
                'enabled' => true,
                'dir' => '.cache',
            ],
        ]);

        self::assertSame($destination . DIRECTORY_SEPARATOR . '.cache', $config->getCachePath());
    }

    public function testOutputFormatValidationRequiresNameAndMediatype(): void
    {
        try {
            new Config([
                'output' => [
                    'formats' => [
                        ['mediatype' => 'text/plain'],
                    ],
                ],
            ]);
            self::fail('Expected missing name validation exception.');
        } catch (ConfigException $e) {
            self::assertStringContainsString('name', $e->getMessage());
            self::assertStringContainsString('is missing', $e->getMessage());
        }

        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('mediatype');

        new Config([
            'output' => [
                'formats' => [
                    ['name' => 'plain'],
                ],
            ],
        ]);
    }

    public function testLanguageCanBeOverriddenToEmptyViaEnvironment(): void
    {
        putenv('CECIL_LANGUAGE=');

        try {
            $this->expectException(ConfigException::class);
            $this->expectExceptionMessage('There is no default "language" key.');

            $config = new Config();
            $config->import([]);
        } finally {
            putenv('CECIL_LANGUAGE');
        }
    }

    public function testThemeAcceptsStringAndListOfStrings(): void
    {
        $config = new Config();
        $config->import(['theme' => 'hyde']);
        self::assertSame(['hyde'], $config->getTheme());

        $config->import(['theme' => ['serviceworker', 'hyde']]);
        self::assertSame(['serviceworker', 'hyde'], $config->getTheme());
    }

    public function testInvalidThemeStructureIsRejected(): void
    {
        $this->expectException(ConfigException::class);

        new Config([
            'theme' => ['name' => 'hyde'],
        ]);
    }

    public function testDefaultPagesAcceptValidPages(): void
    {
        $config = new Config([
            'pages' => [
                'default' => [
                    'code' => ['path' => 'code', 'redirect' => 'https://github.com'],
                    'manifest' => ['path' => 'manifest', 'output' => ['json'], 'excluded' => true],
                    'error' => ['path' => 500, 'layout' => 500],
                    'sitemap' => ['published' => false],
                    'unknown' => ['published' => false],
                ],
            ],
        ]);

        self::assertSame('code', $config->get('pages.default.code.path'));
    }

    public function testDefaultPagesRejectPublishedPageWithoutPath(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('A published default page must define a `path`.');

        new Config([
            'pages' => ['default' => ['code' => ['title' => 'Code']]],
        ]);
    }

    public function testDefaultPagesRejectInvalidVariableType(): void
    {
        $this->expectException(ConfigException::class);
        // the path of the item starts from the root of the configuration
        $this->expectExceptionMessage("The item 'pages\u{a0}›\u{a0}default\u{a0}›\u{a0}code\u{a0}›\u{a0}excluded' expects to be bool, 'yes' given.");

        new Config([
            'pages' => ['default' => ['code' => ['path' => 'code', 'excluded' => 'yes']]],
        ]);
    }

    public function testDataStructureRejectsInvalidLoadType(): void
    {
        $this->expectException(ConfigException::class);

        new Config([
            'data' => ['load' => 'yes'],
        ]);
    }

    public function testStaticStructureRejectsInvalidLoadType(): void
    {
        $this->expectException(ConfigException::class);

        new Config([
            'static' => ['load' => 'yes'],
        ]);
    }

    public function testOptimizeAcceptsBooleanShorthand(): void
    {
        $config = new Config();
        $config->import(['optimize' => true]);

        self::assertTrue($config->isEnabled('optimize'));
    }

    public function testOptimizeRejectsInvalidExtType(): void
    {
        $this->expectException(ConfigException::class);

        new Config([
            'optimize' => [
                'html' => ['ext' => 'html'],
            ],
        ]);
    }

    public function testOutputFormatsNamesMustBeUnique(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('Output formats names must be unique.');

        new Config([
            'output' => [
                'formats' => [
                    ['name' => 'custom', 'mediatype' => 'text/plain'],
                    ['name' => 'custom', 'mediatype' => 'text/html'],
                ],
            ],
        ]);
    }

    public function testOutputFormatRejectsInvalidExcludeType(): void
    {
        $this->expectException(ConfigException::class);

        new Config([
            'output' => [
                'formats' => [
                    ['name' => 'custom', 'mediatype' => 'text/plain', 'exclude' => 'redirect'],
                ],
            ],
        ]);
    }

    public function testCacheDirCanBeEmptyWhenCacheIsDisabled(): void
    {
        $config = new Config(['cache' => ['enabled' => false, 'dir' => '']]);

        self::assertFalse($config->isEnabled('cache'));
    }

    public function testCacheDirMustNotBeEmptyWhenCacheIsEnabled(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('The cache directory (`cache.dir`) must not be empty when cache is enabled.');

        new Config(['cache' => ['dir' => '']]);
    }

    public function testLanguagesRejectInvalidCode(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("languages\u{a0}›\u{a0}1\u{a0}›\u{a0}code");

        new Config([
            'languages' => [
                ['code' => 'en', 'name' => 'English', 'locale' => 'en_US'],
                ['code' => 'french', 'name' => 'Français', 'locale' => 'fr_FR'],
            ],
        ]);
    }

    public function testLanguageStructureRejectsInvalidPrefixType(): void
    {
        $this->expectException(ConfigException::class);

        new Config(['language' => ['code' => 'en', 'prefix' => 'yes']]);
    }

    public function testAssetsRejectInvalidCompileStyle(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('The compilation style must be "expanded" or "compressed".');

        new Config(['assets' => ['compile' => ['style' => 'nested']]]);
    }

    public function testAssetsRejectOutOfRangeImagesQuality(): void
    {
        $this->expectException(ConfigException::class);

        new Config(['assets' => ['images' => ['quality' => 120]]]);
    }

    public function testAssetsImagesCdnAcceptsBooleanOrStructure(): void
    {
        $config = new Config(['assets' => ['images' => ['cdn' => ['url' => 'https://cdn.test/%image_url%', 'svg' => true]]]]);

        self::assertTrue($config->isEnabled('assets.images.cdn'));
    }

    public function testLayoutsAutoescapeAcceptsNull(): void
    {
        $config = new Config(['layouts' => ['autoescape' => null]]);

        self::assertNull($config->get('layouts.autoescape'));
    }

    public function testPagesPaginationRejectsInvalidMax(): void
    {
        $this->expectException(ConfigException::class);

        new Config(['pages' => ['pagination' => ['max' => 0]]]);
    }

    public function testPagesBodyRejectsInvalidExcerptCapture(): void
    {
        $this->expectException(ConfigException::class);

        new Config(['pages' => ['body' => ['excerpt' => ['capture' => 'middle']]]]);
    }

    public function testPagesBodyAnchorsCanBeDisabled(): void
    {
        $config = new Config(['pages' => ['body' => ['anchors' => false]]]);

        self::assertFalse($config->get('pages.body.anchors'));
    }

    public function testPagesSortbyAcceptsStringOrStructure(): void
    {
        $config = new Config(['pages' => ['sortby' => 'title']]);
        self::assertSame('title', $config->get('pages.sortby'));

        $config = new Config(['pages' => ['sortby' => ['variable' => 'weight', 'reverse' => true]]]);
        self::assertSame('weight', $config->get('pages.sortby.variable'));
    }

    public function testLocalizedConfigurationIsValidated(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("languages\u{a0}›\u{a0}1\u{a0}›\u{a0}config\u{a0}›\u{a0}pages\u{a0}›\u{a0}pagination\u{a0}›\u{a0}max");

        new Config([
            'languages' => [
                ['code' => 'en', 'name' => 'English', 'locale' => 'en_US'],
                ['code' => 'fr', 'name' => 'Français', 'locale' => 'fr_FR', 'config' => [
                    'pages' => ['pagination' => ['max' => 0]],
                ]],
            ],
        ]);
    }

    public function testValidLocalizedConfigurationIsMergedWithGlobalValue(): void
    {
        $config = new Config([
            'pages' => ['pagination' => ['max' => 10]],
            'languages' => [
                ['code' => 'en', 'name' => 'English', 'locale' => 'en_US'],
                ['code' => 'fr', 'name' => 'Français', 'locale' => 'fr_FR', 'config' => [
                    'baseline' => 'Une baseline',
                    'pages'    => ['pagination' => ['path' => 'page'], 'paths' => [['section' => 'news', 'path' => 'actualites/:slug']]],
                ]],
            ],
        ]);

        self::assertSame('Une baseline', $config->get('baseline', 'fr'));
        self::assertSame(10, $config->get('pages.pagination.max', 'fr'));
    }

    public function testLocalizedConfigurationOfLanguageAfterDisabledLanguage(): void
    {
        $config = new Config([
            'languages' => [
                ['code' => 'en', 'name' => 'English', 'locale' => 'en_US'],
                ['code' => 'de', 'name' => 'Deutsch', 'locale' => 'de_DE', 'enabled' => false, 'config' => ['title' => 'DE']],
                ['code' => 'fr', 'name' => 'Français', 'locale' => 'fr_FR', 'config' => ['title' => 'FR']],
            ],
        ]);

        self::assertSame('FR', $config->get('title', 'fr'));
        self::assertTrue($config->has('title', 'fr'));
        // the language index (weight) is the position among enabled languages
        self::assertSame(1, $config->getLanguageIndex('fr'));
    }

    public function testNotLocalizableKeysAreReported(): void
    {
        $config = new Config([
            'languages' => [
                ['code' => 'en', 'name' => 'English', 'locale' => 'en_US'],
                ['code' => 'fr', 'name' => 'Français', 'locale' => 'fr_FR', 'config' => [
                    'title'  => 'Titre',
                    'theme'  => 'hyde',
                    'output' => ['dir' => '_site_fr'],
                ]],
            ],
        ]);

        self::assertSame(['fr' => ['theme', 'output.dir']], $config->getIgnoredLocalizedKeys());
    }

    public function testNumericEnvironmentVariableIsCastToNumber(): void
    {
        putenv('CECIL_ASSETS_IMAGES_QUALITY=80');
        putenv('CECIL_CACHE_ASSETS_TTL=3600');
        putenv('CECIL_TITLE=2024');

        try {
            $config = new Config();
            $config->import([]);

            self::assertSame(80, $config->get('assets.images.quality'));
            self::assertSame(3600, $config->get('cache.assets.ttl'));
            // the default value is a string: the value is kept as is
            self::assertSame('2024', $config->get('title'));
        } finally {
            putenv('CECIL_ASSETS_IMAGES_QUALITY');
            putenv('CECIL_CACHE_ASSETS_TTL');
            putenv('CECIL_TITLE');
        }
    }

    public function testBooleanEnvironmentVariableOfNullableOptionIsCastToBoolean(): void
    {
        putenv('CECIL_EXTENSIONS_STRICT=1');

        try {
            $config = new Config();
            $config->import([]);

            self::assertTrue($config->get('extensions.strict'));
        } finally {
            putenv('CECIL_EXTENSIONS_STRICT');
        }
    }

    public function testOutputPageTypeFormatsRejectsNonListValue(): void
    {
        $this->expectException(ConfigException::class);

        new Config([
            'output' => [
                'pagetypeformats' => ['page' => 'html'],
            ],
        ]);
    }

    public function testServerHeadersAcceptValidStructure(): void
    {
        $config = new Config();
        $config->import([
            'server' => [
                'headers' => [
                    [
                        'path' => '/*',
                        'headers' => [
                            ['key' => 'X-Frame-Options', 'value' => 'SAMEORIGIN'],
                        ],
                    ],
                ],
            ],
        ]);

        self::assertSame('/*', $config->get('server.headers')[0]['path']);
    }

    public function testServerHeadersRequirePath(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('path');

        new Config([
            'server' => [
                'headers' => [
                    [
                        'headers' => [
                            ['key' => 'X-Frame-Options', 'value' => 'SAMEORIGIN'],
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function testListOfValuesIsReplacedOnMerge(): void
    {
        $config = new Config();
        $config->import(['output' => ['pagetypeformats' => ['page' => ['html', 'json']]]]);
        $config->import(['output' => ['pagetypeformats' => ['page' => ['html']]]]);

        self::assertSame(['html'], $config->get('output.pagetypeformats.page'));
    }

    public function testListOfValuesIsCombinedWithPreservedList(): void
    {
        $config = new Config(['output' => ['pagetypeformats' => ['homepage' => ['json', 'html']]]]);
        // ie: theme configuration
        $config->import(['output' => ['pagetypeformats' => [
            'homepage' => ['html', 'atom', 'search'],
            'term'     => ['html'],
        ]]], Config::IMPORT_PRESERVE);

        self::assertSame(['json', 'html', 'atom', 'search'], $config->get('output.pagetypeformats.homepage'));
        self::assertSame(['html'], $config->get('output.pagetypeformats.term'));
    }

    public function testListPatchRemovesValueOfPreservedList(): void
    {
        $config = new Config(['output' => ['pagetypeformats' => ['homepage' => ['atom' => false]]]]);
        // ie: theme configuration
        $config->import(['output' => ['pagetypeformats' => ['homepage' => ['html', 'atom', 'search']]]], Config::IMPORT_PRESERVE);

        self::assertSame(['html', 'search'], $config->get('output.pagetypeformats.homepage'));
    }

    public function testOutputFormatsOfPreservedConfigAreKept(): void
    {
        $config = new Config(['output' => ['formats' => [
            ['name' => 'custom', 'mediatype' => 'text/plain', 'extension' => 'txt'],
        ]]]);
        // ie: theme configuration
        $config->import(['output' => ['formats' => [
            ['name' => 'search', 'mediatype' => 'application/json', 'extension' => 'json'],
        ]]], Config::IMPORT_PRESERVE);

        self::assertSame('text/plain', $config->getOutputFormatProperty('custom', 'mediatype'));
        self::assertSame('application/json', $config->getOutputFormatProperty('search', 'mediatype'));
    }

    public function testListPatchIsAppliedToDefaultList(): void
    {
        $config = new Config([
            'output' => ['pagetypeformats' => ['homepage' => ['rss' => true, 'atom' => false]]],
            'pages'  => ['ext' => ['mdx' => true, 'text' => false, 'txt' => false]],
        ]);

        self::assertSame(['html', 'rss'], $config->get('output.pagetypeformats.homepage'));
        self::assertSame(['md', 'markdown', 'mdown', 'mkdn', 'mkd', 'mdx'], $config->get('pages.ext'));
        self::assertSame(['md', 'markdown', 'mdown', 'mkdn', 'mkd', 'mdx'], $config->get('pages')['ext']);
        self::assertSame(['md', 'markdown', 'mdown', 'mkdn', 'mkd', 'mdx'], $config->export()['pages']['ext']);
    }

    public function testListPatchSupportsIntegerValues(): void
    {
        $config = new Config(['assets' => ['images' => ['responsive' => ['widths' => [2560 => true, 480 => false]]]]]);

        self::assertSame([640, 768, 1024, 1366, 1600, 1920, 2560], $config->getAssetsImagesWidths());
    }

    public function testListPatchIsAppliedToImportedList(): void
    {
        $config = new Config(['pages' => ['ext' => ['md', 'txt']]]);
        $config->import(['pages' => ['ext' => ['txt' => false, 'mdx' => true]]]);

        self::assertSame(['md', 'mdx'], $config->get('pages.ext'));
    }

    public function testListPatchIsAppliedToPreservedList(): void
    {
        $config = new Config(['pages' => ['ext' => ['mdx' => true]]]);
        // ie: theme configuration
        $config->import(['pages' => ['ext' => ['md', 'txt']]], Config::IMPORT_PRESERVE);

        self::assertSame(['md', 'txt', 'mdx'], $config->get('pages.ext'));
    }

    public function testOutputFormatsAreMergedByName(): void
    {
        $config = new Config(['output' => ['formats' => [
            ['name' => 'rss', 'filename' => 'feed'],
            ['name' => 'custom', 'mediatype' => 'text/plain', 'extension' => 'txt'],
        ]]]);

        self::assertSame('feed', $config->getOutputFormatProperty('rss', 'filename'));
        self::assertSame('application/rss+xml', $config->getOutputFormatProperty('rss', 'mediatype'));
        self::assertSame('text/plain', $config->getOutputFormatProperty('custom', 'mediatype'));
        self::assertCount(1, array_filter($config->get('output.formats'), fn ($format) => $format['name'] === 'rss'));
    }

    public function testListOfItemsIsConcatenatedOnMerge(): void
    {
        $config = new Config(['menus' => ['main' => [['id' => 'a']]]]);
        $config->import(['menus' => ['main' => [['id' => 'b']]]]);

        self::assertSame([['id' => 'a'], ['id' => 'b']], $config->get('menus.main'));
    }

    public function testMapIsMergedWithDefaultMap(): void
    {
        $config = new Config(['layouts' => ['translations' => ['formats' => [
            'xliff' => ['loader' => 'Symfony\Component\Translation\Loader\XliffFileLoader', 'ext' => ['xlf']],
        ]]]]);

        self::assertSame(['yaml', 'mo', 'xliff'], array_keys($config->get('layouts.translations.formats')));
        self::assertSame(['md', 'markdown', 'mdown', 'mkdn', 'mkd', 'text', 'txt'], $config->get('pages')['ext']);
    }

    public function testThemeOverridesDefaultAndSiteOverridesTheme(): void
    {
        $config = new Config(['description' => 'Site description']);
        // ie: theme configuration
        $config->import([
            'title'       => 'Theme title',
            'description' => 'Theme description',
            'pages'       => ['default' => ['404' => ['title' => 'Oops']]],
            'output'      => ['formats' => [['name' => 'rss', 'filename' => 'feed']]],
        ], Config::IMPORT_PRESERVE);

        self::assertSame('Theme title', $config->get('title'));
        self::assertSame('Site description', $config->get('description'));
        self::assertSame('Oops', $config->get('pages.default.404.title'));
        self::assertSame('404', $config->get('pages.default.404.layout'));
        self::assertSame('feed', $config->getOutputFormatProperty('rss', 'filename'));
        self::assertSame('application/rss+xml', $config->getOutputFormatProperty('rss', 'mediatype'));
    }

    public function testFirstThemeOverridesNextThemes(): void
    {
        $config = new Config();
        $config->import(['title' => 'First theme'], Config::IMPORT_PRESERVE);
        $config->import(['title' => 'Second theme'], Config::IMPORT_PRESERVE);

        self::assertSame('First theme', $config->get('title'));
    }

    public function testSiteConfigurationIsNotOverriddenByThemeImportedAfter(): void
    {
        $config = new Config(['pages' => ['generators' => ['Custom' => 'App\Generator\Custom']]]);
        $config->import(['pages' => ['generators' => ['Custom' => 'Theme\Generator\Custom']]], Config::IMPORT_PRESERVE);

        self::assertSame('App\Generator\Custom', $config->get('pages.generators.Custom'));
        self::assertSame('Cecil\Generator\Section', $config->get('pages.generators.Section.class'));
    }

    public function testBuiltInExtensionCanBeDisabledOrMoved(): void
    {
        $config = new Config(['pages' => ['generators' => ['Redirect' => false, 'Section' => ['priority' => 45]]]]);

        self::assertFalse($config->get('pages.generators.Redirect.enabled'));
        self::assertSame('Cecil\Generator\Section', $config->get('pages.generators.Section.class'));
        self::assertSame(45, $config->get('pages.generators.Section.priority'));
    }

    public function testLanguagesReplaceDefaultLanguages(): void
    {
        $config = new Config([
            'language'  => 'fr',
            'languages' => [['code' => 'fr', 'locale' => 'fr_FR']],
        ]);

        self::assertSame(['fr'], array_column($config->getLanguages(), 'code'));
    }

    public function testLocalizedMapIsMergedWithGlobalMap(): void
    {
        $config = new Config([
            'language'  => 'en',
            'date'      => ['format' => 'Y-m-d', 'timezone' => 'Europe/Paris'],
            'languages' => [
                ['code' => 'en', 'locale' => 'en_US'],
                ['code' => 'fr', 'locale' => 'fr_FR', 'config' => ['date' => ['format' => 'j F Y']]],
            ],
        ]);

        self::assertSame(['format' => 'j F Y', 'timezone' => 'Europe/Paris'], $config->get('date', 'fr'));
        self::assertSame(['format' => 'j F Y'], $config->get('date', 'fr', false));
    }

    public function testBooleanShorthandEnablesOrDisablesMap(): void
    {
        $config = new Config(['cache' => true, 'optimize' => true, 'pages' => ['pagination' => false]]);

        self::assertTrue($config->isEnabled('cache'));
        self::assertSame('.cache', $config->get('cache.dir'));
        self::assertTrue($config->isEnabled('optimize'));
        self::assertTrue($config->isEnabled('optimize.html'));
        self::assertFalse($config->isEnabled('pages.pagination'));
        self::assertSame(5, $config->get('pages.pagination.max'));
    }

    public function testEnvironmentVariableBooleanShorthandKeepsMap(): void
    {
        putenv('CECIL_CACHE=true');

        try {
            $config = new Config();
            $config->import([]);

            self::assertTrue($config->isEnabled('cache'));
            self::assertSame('.cache', $config->get('cache.dir'));
        } finally {
            putenv('CECIL_CACHE');
        }
    }

    public function testExportContainsDefaultValues(): void
    {
        $export = (new Config(['title' => 'Exported title']))->export();

        self::assertSame('Exported title', $export['title']);
        self::assertSame('_site', $export['output']['dir']);
        self::assertArrayHasKey('generators', $export['pages']);
    }

    public function testPagesSchemaAcceptsValidDefinitions(): void
    {
        $config = new Config([
            'pages' => [
                'validation' => 'strict',
                'schema'     => [
                    '*'    => ['title' => ['type' => 'string', 'required' => true]],
                    'blog' => [
                        'author' => 'string',
                        'tags'   => ['type' => 'list', 'items' => 'string', 'max' => 5],
                        'rating' => ['type' => 'int', 'min' => 1, 'max' => 5, 'default' => 3],
                        'status' => ['type' => 'string', 'enum' => ['draft', 'review']],
                    ],
                ],
            ],
        ]);

        self::assertSame('strict', $config->get('pages.validation'));
        self::assertSame('string', $config->get('pages.schema.blog.author'));
    }

    public function testPagesValidationRejectsUnknownMode(): void
    {
        $this->expectException(ConfigException::class);

        new Config(['pages' => ['validation' => 'fatal']]);
    }

    public function testPagesSchemaRejectsUnknownType(): void
    {
        $this->expectException(ConfigException::class);

        new Config(['pages' => ['schema' => ['blog' => ['author' => 'text']]]]);
    }

    public function testPagesSchemaRejectsUnknownRule(): void
    {
        $this->expectException(ConfigException::class);

        new Config(['pages' => ['schema' => ['blog' => ['author' => ['type' => 'string', 'mandatory' => true]]]]]);
    }

    public function testPagesSchemaAcceptsNestedDefinitions(): void
    {
        $images = [
            'type'  => 'list',
            'min'   => 1,
            'items' => [
                'type'   => 'map',
                'fields' => [
                    'file' => ['type' => 'string', 'required' => true, 'pattern' => '^[\w-]+\.(png|jpe?g|gif|webp)$'],
                    'alt'  => ['type' => 'string', 'required' => true, 'min' => 20],
                    'meta' => ['type' => 'map', 'fields' => ['tags' => ['type' => 'list', 'items' => 'string'], 'credit' => 'string']],
                ],
            ],
        ];
        $config = new Config(['pages' => ['schema' => ['illustrations' => ['images' => $images]]]]);

        self::assertSame($images, $config->get('pages.schema.illustrations.images'));
    }

    public function testPagesSchemaRejectsInvalidNestedDefinition(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("'pages\u{a0}›\u{a0}schema\u{a0}›\u{a0}blog\u{a0}›\u{a0}author\u{a0}›\u{a0}fields\u{a0}›\u{a0}links\u{a0}›\u{a0}items\u{a0}›\u{a0}type'");

        new Config(['pages' => ['schema' => ['blog' => ['author' => [
            'type'   => 'map',
            'fields' => ['links' => ['type' => 'list', 'items' => ['type' => 'url']]],
        ]]]]]);
    }

    public function testPagesSchemaRejectsFieldsOnNonMap(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('the `fields` rule expects the `map` type');

        new Config(['pages' => ['schema' => ['blog' => ['tags' => ['type' => 'list', 'fields' => ['name' => 'string']]]]]]);
    }

    public function testPagesSchemaRejectsRulesOnMapWithFields(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('rules are not allowed on a map with `fields`');

        new Config(['pages' => ['schema' => ['blog' => ['author' => ['type' => 'map', 'max' => 2, 'fields' => ['name' => 'string']]]]]]);
    }

    public function testPagesSchemaAcceptsPageKeysAndFieldDescriptions(): void
    {
        $text = ['type' => 'string', 'format' => 'markdown', 'label' => 'Description', 'description' => 'Rendered as Markdown.'];
        $config = new Config(['pages' => ['schema' => [
            'cv'         => ['sections' => ['type' => 'list', 'label' => 'Sections', 'items' => ['type' => 'map', 'fields' => ['text' => $text]]]],
            'blog/index' => ['intro' => ['type' => 'string', 'format' => 'text']],
        ]]]);

        self::assertSame($text, $config->get('pages.schema.cv.sections.items.fields.text'));
        self::assertSame('text', $config->get('pages.schema')['blog/index']['intro']['format']);
    }

    public function testPagesSchemaAcceptsConditionalFields(): void
    {
        $fields = [
            'type'    => 'string',
            'items'   => ['type' => 'list', 'when' => ['type' => 'links'], 'required' => true],
            'options' => ['type' => 'map', 'when' => ['type' => ['links', 'gallery'], 'featured' => true], 'fields' => ['columns' => 'int']],
        ];
        $config = new Config(['pages' => ['schema' => ['index' => ['blocks' => ['type' => 'list', 'items' => ['type' => 'map', 'fields' => $fields]]]]]]);

        self::assertSame($fields, $config->get('pages.schema.index.blocks.items.fields'));
    }

    public function testPagesSchemaRejectsEmptyCondition(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("'pages\u{a0}›\u{a0}schema\u{a0}›\u{a0}blog\u{a0}›\u{a0}items\u{a0}›\u{a0}when'");

        new Config(['pages' => ['schema' => ['blog' => ['items' => ['type' => 'list', 'when' => []]]]]]);
    }

    public function testPagesSchemaRejectsConditionOnListItems(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('the `when` rule is not allowed on the items of a list');

        new Config(['pages' => ['schema' => ['blog' => ['gallery' => ['type' => 'list', 'items' => ['type' => 'map', 'when' => ['layout' => 'gallery'], 'fields' => ['file' => 'string']]]]]]]);
    }

    public function testPagesSchemaRejectsUnknownFormat(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("'pages\u{a0}›\u{a0}schema\u{a0}›\u{a0}blog\u{a0}›\u{a0}cover\u{a0}›\u{a0}format'");

        new Config(['pages' => ['schema' => ['blog' => ['cover' => ['type' => 'string', 'format' => 'image']]]]]);
    }

    public function testPagesSchemaRejectsFormatOnNonString(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('the `format` rule expects the `string` type');

        new Config(['pages' => ['schema' => ['blog' => ['links' => ['type' => 'list', 'format' => 'url']]]]]);
    }

    public function testMenusAcceptValidEntries(): void
    {
        $config = new Config([
            'menus' => [
                'main' => [
                    ['id' => 'index', 'name' => 'Home', 'weight' => -999],
                    ['id' => 'about', 'enabled' => false],
                    ['id' => 'author', 'name' => 'The author', 'url' => 'https://ligny.fr', 'weight' => 777],
                ],
                'footer' => [
                    ['id' => '404', 'weight' => 999],
                ],
            ],
        ]);

        self::assertSame('author', $config->get('menus.main.2.id'));
    }

    public function testMenusEntryRequiresId(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("menus\u{a0}›\u{a0}main\u{a0}›\u{a0}0\u{a0}›\u{a0}id");

        new Config(['menus' => ['main' => [['name' => 'About', 'url' => '/about/']]]]);
    }

    public function testMenusEntryRejectsEmptyId(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('Menu entry "id" must not be empty.');

        new Config(['menus' => ['main' => [['id' => ' ']]]]);
    }

    public function testMenusEntryRejectsInvalidWeightType(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("menus\u{a0}›\u{a0}main\u{a0}›\u{a0}0\u{a0}›\u{a0}weight");

        new Config(['menus' => ['main' => [['id' => 'about', 'weight' => 'first']]]]);
    }

    public function testMenusRejectMenuNotDefinedAsList(): void
    {
        $this->expectException(ConfigException::class);

        new Config(['menus' => ['main' => 'about']]);
    }

    public function testLocalizedMenusAreValidated(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("languages\u{a0}›\u{a0}1\u{a0}›\u{a0}config\u{a0}›\u{a0}menus");

        new Config([
            'languages' => [
                ['code' => 'en', 'name' => 'English', 'locale' => 'en_US'],
                ['code' => 'fr', 'name' => 'Français', 'locale' => 'fr_FR', 'config' => [
                    'menus' => ['main' => [['id' => 'about', 'enabled' => 'no']]],
                ]],
            ],
        ]);
    }

    public function testTaxonomiesAcceptValidVocabularies(): void
    {
        $config = new Config([
            'taxonomies' => ['tags' => 'tag', 'categories' => 'category', 'tests' => 'disabled'],
        ]);

        self::assertSame('tag', $config->get('taxonomies.tags'));
    }

    public function testTaxonomiesRejectListOfVocabularies(): void
    {
        $this->expectException(ConfigException::class);

        new Config(['taxonomies' => ['tag', 'category']]);
    }

    public function testTaxonomiesRejectInvalidSingularType(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("taxonomies\u{a0}›\u{a0}tags");

        new Config(['taxonomies' => ['tags' => ['singular' => 'tag']]]);
    }

    public function testTaxonomiesRejectEmptySingular(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('Vocabulary singular name must not be empty.');

        new Config(['taxonomies' => ['tags' => '']]);
    }

    public function testMetatagsAcceptValidOptions(): void
    {
        $config = new Config([
            'metatags' => [
                'title' => ['divider' => ' | ', 'only' => false, 'pagination' => ['shownumber' => true, 'label' => 'Page %s']],
                'robots' => 'noindex',
                'favicon' => ['image' => 'icon.png', 'sizes' => ['icon' => [32, 192], 'apple-touch-icon' => [180]]],
                'navigation' => false,
                'image' => true,
                'og' => true,
                'articles' => ['blog', 'news'],
                'twitter' => false,
                'mastodon' => false,
                'dc' => true,
                'data' => [
                    'article' => 'NewsArticle',
                    'publisher' => ['type' => 'Person', 'name' => 'Jane', 'logo' => 'logo.png', 'url' => 'https://jane.tld', 'sameAs' => ['https://x.com/jane']],
                ],
                'custom' => ['any' => 'value'],
            ],
        ]);

        self::assertSame('NewsArticle', $config->get('metatags.data.article'));
    }

    public function testMetatagsAcceptBooleanShorthands(): void
    {
        $config = new Config([
            'metatags' => ['favicon' => false, 'data' => true, 'articles' => 'blog'],
        ]);

        self::assertFalse($config->get('metatags.favicon'));
    }

    public function testMetatagsRejectInvalidOptionType(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("metatags\u{a0}›\u{a0}og");

        new Config(['metatags' => ['og' => 'yes']]);
    }

    public function testMetatagsRejectInvalidFaviconSizes(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("metatags\u{a0}›\u{a0}favicon");

        new Config(['metatags' => ['favicon' => ['sizes' => ['icon' => ['32x32']]]]]);
    }

    public function testMetatagsRejectInvalidStructuredDataPublisher(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("metatags\u{a0}›\u{a0}jsonld");

        new Config(['metatags' => ['jsonld' => ['publisher' => ['sameAs' => 'https://x.com/jane']]]]);
    }

    public function testAuthorAcceptsNameOrStructure(): void
    {
        $config = new Config(['author' => 'Jane']);
        self::assertSame('Jane', $config->get('author'));

        $config = new Config([
            'author' => ['name' => 'Jane Doe', 'firstname' => 'Jane', 'lastname' => 'Doe', 'url' => 'https://jane.tld', 'email' => 'jane@jane.tld', 'avatar' => 'jane.png', 'custom' => true],
        ]);
        self::assertSame('Jane Doe', $config->get('author.name'));
    }

    public function testAuthorRejectsInvalidPropertyType(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("author\u{a0}›\u{a0}url");

        new Config(['author' => ['name' => 'Jane', 'url' => ['https://jane.tld']]]);
    }

    public function testSocialAcceptsNetworks(): void
    {
        $config = new Config([
            'social' => [
                'twitter' => ['url' => 'https://x.com/jane', 'site' => 'jane', 'creator' => 'jane'],
                'mastodon' => ['url' => 'https://mastodon.social/@jane', 'creator' => '@jane@mastodon.social'],
                'facebook' => ['url' => 'https://facebook.com/jane', 'id' => 123456789, 'username' => 'jane'],
                'github' => ['url' => 'https://github.com/jane'],
            ],
        ]);

        self::assertSame(123456789, $config->get('social.facebook.id'));
    }

    public function testSocialRejectsNetworkNotDefinedAsMap(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("social\u{a0}›\u{a0}twitter");

        new Config(['social' => ['twitter' => 'jane']]);
    }

    public function testSocialRejectsInvalidUrlType(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("social\u{a0}›\u{a0}github\u{a0}›\u{a0}url");

        new Config(['social' => ['github' => ['url' => true]]]);
    }

    public function testImageAcceptsPath(): void
    {
        $config = new Config(['image' => 'images/social.png']);

        self::assertSame('images/social.png', $config->get('image'));
    }

    public function testImageRejectsInvalidType(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage("The item 'image' expects to be null or string, array given.");

        new Config(['image' => ['src' => 'images/social.png']]);
    }
}
