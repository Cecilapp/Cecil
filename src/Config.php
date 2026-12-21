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

namespace Cecil;

use Cecil\Collection\Page\Schema as PageSchema;
use Cecil\Config\Deprecations;
use Cecil\Config\Merger;
use Cecil\Config\SchemaLoader;
use Cecil\Exception\ConfigException;
use Dflydev\DotAccessData\Data;
use Dflydev\DotAccessData\Exception\DataException;
use Nette\Schema\Elements\AnyOf;
use Nette\Schema\Elements\Structure;
use Nette\Schema\Expect;
use Nette\Schema\Message;
use Nette\Schema\Processor;
use Nette\Schema\Schema;
use Nette\Schema\ValidationException;
use Symfony\Component\Yaml\Exception\ParseException;
use Symfony\Component\Yaml\Yaml;

/**
 * Configuration class.
 *
 * This class is used to manage the configuration of the application.
 * It allows to import, export, validate and access configuration data.
 * It also provides methods to handle paths, languages, themes, and cache.
 */
class Config
{
    public const int IMPORT_PRESERVE = 0;
    public const int IMPORT_REPLACE = 1;
    public const int IMPORT_MERGE = 2;
    public const string LANG_CODE_PATTERN = '([a-z]{2}(-[A-Z]{2})?)'; // "fr" or "fr-FR"
    public const string LANG_LOCALE_PATTERN = '[a-z]{2}(_[A-Z]{2})?(_[A-Z]{2})?'; // "fr" or "fr_FR" or "no_NO_NY"
    /**
     * Configuration keys that are read for the whole site only: their localized value (`languages.<n>.config`) is ignored.
     */
    public const array NOT_LOCALIZABLE_KEYS = [
        'language',
        'languages',
        'theme',
        'cache',
        'extensions',
        'optimize',
        'server',
        'data',
        'static',
        'pages.dir',
        'pages.ext',
        'pages.frontmatter',
        'pages.converter',
        'pages.generators',
        'pages.default',
        'pages.validation',
        'pages.schema',
        'output.dir',
        'output.formats',
        'output.postprocessors',
        'layouts.dir',
        'layouts.extensions',
        'layouts.autoescape',
        'assets.dir',
    ];

    /**
     * Effective configuration: the default configuration, overridden by the themes configuration,
     * itself overridden by the site configuration and the environment variables.
     * This is a Data object, which allows to use dot notation to access configuration keys.
     * For example: $config->get('key.subkey') or $config->has('key.subkey').
     * @var Data
     */
    protected Data $data;
    /**
     * Default configuration.
     */
    protected Data $default;
    /**
     * Themes configuration layer.
     * @var array<string, mixed>
     */
    protected array $themes = [];
    /**
     * Front matter schemas (`pages.schema`) of the themes configuration, by import order (the first one takes precedence):
     * kept out of the themes configuration layer, as they are merged field by field.
     * @var array<int|string, array<mixed>>
     */
    protected array $themesSchemas = [];
    /**
     * Site configuration layer.
     * @var array<string, mixed>
     */
    protected array $site = [];
    /**
     * Source directory.
     * This is the directory where the source files are located.
     * It is used to resolve relative paths in the configuration.
     * If not set, it defaults to the current working directory.
     * @var string|null
     */
    protected ?string $sourceDir = null;
    /**
     * Destination directory.
     * This is the directory where the output files will be generated.
     * It is used to resolve relative paths in the configuration.
     * If not set, it defaults to the source directory.
     * @var string|null
     */
    protected ?string $destinationDir = null;
    /**
     * Languages list as array.
     * This is used to store the languages defined in the configuration.
     * It is initialized to null and will be populated when the languages are requested.
     * @var array<int, array<string, mixed>>|null
     * @see Config::getLanguages()
     * @see Config::getLanguageDefault()
     */
    protected ?array $languages = null;

    /**
     * Build the Config object with the default config + the optional given array.
     *
     * @param array<string, mixed>|null $config
     */
    public function __construct(?array $config = null)
    {
        // default configuration
        $defaultConfigFile = Util\File::getRealPath('../config/default.php');
        $this->default = new Data(include $defaultConfigFile);
        $this->data = new Data($this->default->export());
        // import config array if provided
        if ($config !== null) {
            $this->import($config);
        }
    }

    /**
     * Imports (and validate) configuration.
     * The mode can be:
     * - Config::IMPORT_PRESERVE: imports a theme configuration, overridden by the site configuration and by previously imported themes.
     * - Config::IMPORT_REPLACE: imports a site configuration, replacing existing lists of items.
     * - Config::IMPORT_MERGE: imports a site configuration, concatenating existing lists of items.
     *
     * The effective configuration is the default configuration, overridden by the themes configuration,
     * itself overridden by the site configuration and by the environment variables.
     *
     * Maps are merged key by key, lists of values are replaced as a whole (combined between themes and site),
     * and a map of booleans applied to a list of values adds (`true`) or removes (`false`) items.
     * @see Config::mergeValues()
     *
     * @param array<string, mixed> $config Configuration array to import
     * @param self::IMPORT_* $mode Import mode (default: Config::IMPORT_MERGE)
     * @param string|null    $source Source of the configuration (ie: file path), used in error messages
     *
     * @throws ConfigException
     */
    public function import(array $config, int $mode = self::IMPORT_MERGE, ?string $source = null): void
    {
        // deprecated options are checked before merging, to report their actual source
        Deprecations::check($config, $source);
        Deprecations::check($this->getEnvConfig(), 'environment variables', true);
        // `theme: <name>` shorthand: imported as a list, so the themes required by a theme can be added to it
        if (\is_string($config['theme'] ?? null) && $config['theme'] !== '') {
            $config['theme'] = [$config['theme']];
        }
        if ($mode === self::IMPORT_PRESERVE) {
            // front matter schemas are merged field by field (see `setPagesSchema()`), not by the merger
            if (\is_array($config['pages'] ?? null) && \array_key_exists('schema', $config['pages'])) {
                // indexed by source, so a theme imported again keeps its rank
                $this->themesSchemas[$source ?? \count($this->themesSchemas)] = (array) $config['pages']['schema'];
                unset($config['pages']['schema']);
            }
            $this->themes = Merger::merge($config, $this->themes, self::IMPORT_PRESERVE);
        } else {
            $this->site = Merger::merge($this->site, $config, $mode);
        }
        $this->load();
    }

    /**
     * Loads the effective configuration from its layers (default, themes and site), then validates it.
     *
     * @throws ConfigException
     */
    private function load(): void
    {
        $this->data = new Data(Merger::merge(
            $this->default->export(),
            Merger::merge($this->themes, $this->site, self::IMPORT_PRESERVE),
            self::IMPORT_REPLACE
        ));
        $this->languages = null;
        $this->setFromEnv();     // override configuration with environment variables
        $this->setPagesSchema(); // front matter schemas, including the schemas directories
        $this->validate();       // validate configuration
    }

    /**
     * Sets the effective front matter schemas (`pages.schema`), merged field by field, from the lowest to the highest priority:
     * `schemas/` directories of the themes (a theme overrides the themes after it in the list), `pages.schema` of the themes configuration
     * (a theme overrides the themes imported after it), `schemas/` directory of the site, `pages.schema` of the site configuration,
     * then the environment variables (ie: `CECIL_PAGES_SCHEMA_BLOG_AUTHOR`).
     * The `schemas/` directories are loaded once the source directory is set.
     *
     * @see SchemaLoader
     *
     * @throws ConfigException
     */
    private function setPagesSchema(): void
    {
        $layers = [];
        if ($this->sourceDir !== null) {
            foreach (array_reverse($this->getTheme() ?? []) as $theme) {
                $layers[] = SchemaLoader::load($this->getThemeDirPath($theme, SchemaLoader::DIR), "themes/$theme/" . SchemaLoader::DIR);
            }
        }
        foreach (array_reverse($this->themesSchemas) as $schemas) {
            $layers[] = $schemas;
        }
        if ($this->sourceDir !== null) {
            $layers[] = SchemaLoader::load(Util::joinFile($this->sourceDir, SchemaLoader::DIR));
        }
        $layers[] = (array) ($this->site['pages']['schema'] ?? []);
        if (!empty($schemas = SchemaLoader::merge(...$layers))) {
            $this->data->set('pages.schema', $schemas);
            // environment variables override the front matter schemas too
            $this->setFromEnv('pages.schema');
        }
    }

    /**
     * Get configuration as an array.
     *
     * @return array<string, mixed>
     */
    public function export(): array
    {
        return $this->data->export();
    }

    /**
     * Loads and parse a YAML file.
     *
     * @return array<string, mixed>
     */
    public static function loadFile(string $file, bool $ignore = false): array
    {
        if (!Util\File::getFS()->exists($file)) {
            if ($ignore) {
                return [];
            }
            throw new ConfigException(\sprintf('File "%s" does not exist.', $file));
        }
        if (false === $fileContent = Util\File::fileGetContents($file)) {
            throw new ConfigException(\sprintf('Unable to read file "%s".', $file));
        }
        try {
            return Yaml::parse($fileContent, Yaml::PARSE_DATETIME) ?? [];
        } catch (ParseException $e) {
            throw new ConfigException(\sprintf('"%s" parsing error: %s', $file, $e->getMessage()));
        }
    }

    /**
     * Is configuration's key exists?
     *
     * @param string $key      Configuration key
     * @param string $language Language code (optional)
     * @param bool   $fallback Set to false to not return the value in the default language as fallback
     */
    public function has(string $key, ?string $language = null, bool $fallback = true): bool
    {
        if ($language !== null) {
            $langIndex = $this->getLanguageConfigIndex($language);
            if ($this->data->has("languages.$langIndex.config.$key")) {
                return true;
            }
            if ($language !== $this->getLanguageDefault() && $fallback === false) {
                return $this->default->has($key);
            }
        }

        return $this->data->has($key);
    }

    /**
     * Get the value of a configuration's key.
     *
     * @param string $key      Configuration key
     * @param string $language Language code (optional)
     * @param bool   $fallback Set to false to not return the value in the default language as fallback
     *
     * @return mixed|null
     */
    public function get(string $key, ?string $language = null, bool $fallback = true)
    {
        $value = $this->data->has($key) ? $this->data->get($key) : null;
        if ($language !== null) {
            if ($language !== $this->getLanguageDefault() && $fallback === false) {
                $value = $this->getDefault($key);
            }
            $langIndex = $this->getLanguageConfigIndex($language);
            $keyLang = "languages.$langIndex.config.$key";
            if ($this->data->has($keyLang)) {
                // localized value overrides the global (or default) value
                return $value === null
                    ? $this->data->get($keyLang)
                    : Merger::mergeValues($value, $this->data->get($keyLang), self::IMPORT_REPLACE, $key);
            }
        }

        return $value;
    }

    /**
     * Is an option is enabled?
     * Checks if the key is set to `false` or if subkey `enabled` is set to `false`.
     */
    public function isEnabled(string $key, ?string $language = null, bool $fallback = true): bool
    {
        // `$key.enabled` can't exist without `$key`
        if (!$this->has($key, $language, $fallback)) {
            return false;
        }
        $value = $this->get($key, $language, $fallback);
        if ($value === true) {
            return true;
        }
        // without language, the `enabled` subkey is read from the value itself
        if ($language === null) {
            if (\is_array($value) && \array_key_exists('enabled', $value)) {
                return $value['enabled'] === true;
            }

            return $value !== false;
        }
        if ($this->has("$key.enabled", $language, $fallback)) {
            return $this->get("$key.enabled", $language, $fallback) === true;
        }

        return $value !== false;
    }

    /**
     * Set the source directory.
     *
     * The front matter schemas of the `schemas/` directories are loaded from the source directory.
     *
     * @throws \InvalidArgumentException
     * @throws ConfigException
     */
    public function setSourceDir(string $sourceDir): self
    {
        if (!is_dir($sourceDir)) {
            throw new \InvalidArgumentException(\sprintf('The directory "%s" is not a valid source.', $sourceDir));
        }
        $this->sourceDir = $sourceDir;
        // each schema file is validated when loaded
        $this->setPagesSchema();

        return $this;
    }

    /**
     * Get the source directory.
     */
    public function getSourceDir(): string
    {
        if ($this->sourceDir === null) {
            return getcwd() ?: throw new ConfigException('Unable to get current working directory.');
        }

        return $this->sourceDir;
    }

    /**
     * Set the destination directory.
     *
     * @throws \InvalidArgumentException
     */
    public function setDestinationDir(string $destinationDir): self
    {
        if (!is_dir($destinationDir)) {
            throw new \InvalidArgumentException(\sprintf('The directory "%s" is not a valid destination.', $destinationDir));
        }
        $this->destinationDir = $destinationDir;

        return $this;
    }

    /**
     * Get the destination directory.
     */
    public function getDestinationDir(): string
    {
        if ($this->destinationDir === null) {
            return $this->getSourceDir();
        }

        return $this->destinationDir;
    }

    /*
     * Path helpers.
     */

    /**
     * Returns the path of the pages directory.
     */
    public function getPagesPath(): string
    {
        return Util::joinFile($this->getSourceDir(), (string) $this->get('pages.dir'));
    }

    /**
     * Returns the path of the output directory.
     */
    public function getOutputPath(): string
    {
        return Util::joinFile($this->getDestinationDir(), (string) $this->get('output.dir'));
    }

    /**
     * Returns the path of the data directory.
     */
    public function getDataPath(): string
    {
        return Util::joinFile($this->getSourceDir(), (string) $this->get('data.dir'));
    }

    /**
     * Returns the path of templates directory.
     */
    public function getLayoutsPath(): string
    {
        return Util::joinFile($this->getSourceDir(), (string) $this->get('layouts.dir'));
    }

    /**
     * Returns the path of internal templates directory.
     */
    public function getLayoutsInternalPath(): string
    {
        return Util\File::getRealPath('../resources/layouts');
    }

    /**
     * Returns the templates directories, by priority: site, themes, then internal.
     *
     * @return list<string>
     */
    public function getLayoutsPaths(): array
    {
        $paths = [];

        // layouts/
        if (is_dir($this->getLayoutsPath())) {
            $paths[] = $this->getLayoutsPath();
        }
        // <theme>/layouts/
        if ($this->hasTheme()) {
            foreach ($this->getTheme() ?? [] as $theme) {
                // a theme may not have layouts (e.g.: config/data/assets only)
                if (is_dir($this->getThemeDirPath($theme))) {
                    $paths[] = $this->getThemeDirPath($theme);
                }
            }
        }
        // resources/layouts/
        if (is_dir($this->getLayoutsInternalPath())) {
            $paths[] = $this->getLayoutsInternalPath();
        }

        return $paths;
    }

    /**
     * Returns the layout for a section.
     */
    public function getLayoutSection(?string $section): ?string
    {
        if ($layout = $this->get('layouts.sections')[$section] ?? null) {
            return $layout;
        }

        return $section;
    }

    /**
     * Returns the path of translations directory.
     */
    public function getTranslationsPath(): string
    {
        return Util::joinFile($this->getSourceDir(), (string) $this->get('layouts.translations.dir'));
    }

    /**
     * Returns the translations formats (`layouts.translations.formats`): the loader class and the files extensions, indexed by format.
     *
     * @return array<string, array{loader: string, ext: array<string>}>
     */
    public function getTranslationsFormats(): array
    {
        $formats = [];
        foreach ((array) $this->get('layouts.translations.formats') as $format => $config) {
            if (\is_string($config)) {
                $formats[$config] = [
                    'loader' => \sprintf('Symfony\\Component\\Translation\\Loader\\%sFileLoader', ucfirst($config)),
                    'ext'    => [$config],
                ];

                continue;
            }
            if (!\is_array($config)) {
                continue;
            }

            $format = \is_string($format) ? $format : ($config['name'] ?? null);
            if (!\is_string($format) || $format === '') {
                continue;
            }

            $extensions = [];
            foreach ((array) ($config['ext'] ?? [$format]) as $ext) {
                if (!\is_string($ext) || $ext === '') {
                    continue;
                }
                $extensions[] = $ext;
            }

            $formats[$format] = [
                'loader' => \is_string($config['loader'] ?? null)
                    ? $config['loader']
                    : \sprintf('Symfony\\Component\\Translation\\Loader\\%sFileLoader', ucfirst($format)),
                'ext' => $extensions,
            ];
        }

        return $formats;
    }

    /**
     * Returns the path of internal translations directory.
     */
    public function getTranslationsInternalPath(): string
    {
        return Util\File::getRealPath('../resources/translations');
    }

    /**
     * Returns the path of themes directory.
     */
    public function getThemesPath(): string
    {
        return Util::joinFile($this->getSourceDir(), 'themes');
    }

    /**
     * Returns the path of static files directory.
     */
    public function getStaticPath(): string
    {
        return Util::joinFile($this->getSourceDir(), (string) $this->get('static.dir'));
    }

    /**
     * Returns the path of assets files directory.
     */
    public function getAssetsPath(): string
    {
        return Util::joinFile($this->getSourceDir(), (string) $this->get('assets.dir'));
    }

    /**
     * Returns the path of remote assets files directory (in cache).
     *
     * @return string
     */
    public function getAssetsRemotePath(): string
    {
        return Util::joinFile($this->getCacheAssetsPath(), 'remote');
    }

    /**
     * Returns cache path.
     *
     * @throws ConfigException
     */
    public function getCachePath(): string
    {
        if (empty((string) $this->get('cache.dir'))) {
            throw new ConfigException(\sprintf('The cache directory (`%s`) is not defined.', 'cache.dir'));
        }
        if ($this->isCacheDirIsAbsolute()) {
            $cacheDir = Util::joinFile((string) $this->get('cache.dir'), 'cecil');
            Util\File::getFS()->mkdir($cacheDir);

            return $cacheDir;
        }

        return Util::joinFile($this->getDestinationDir(), (string) $this->get('cache.dir'));
    }

    /**
     * Returns cache path of templates.
     */
    public function getCacheTemplatesPath(): string
    {
        return Util::joinFile($this->getCachePath(), 'templates');
    }

    /**
     * Returns cache path of translations.
     */
    public function getCacheTranslationsPath(): string
    {
        return Util::joinFile($this->getCachePath(), 'translations');
    }

    /**
     * Returns cache path of assets.
     */
    public function getCacheAssetsPath(): string
    {
        return Util::joinFile($this->getCachePath(), 'assets');
    }

    /*
     * Output helpers.
     */

    /**
     * Returns the property value of an output format.
     *
     * @return string|array<int, string>|null
     *
     * @throws ConfigException
     */
    public function getOutputFormatProperty(string $name, string $property): string|array|null
    {
        return self::findOutputFormatProperty((array) $this->get('output.formats'), $name, $property);
    }

    /**
     * Returns several property values of an output format, indexed by property name.
     *
     * @param list<string> $properties
     *
     * @return array<string, string|array<int, string>|null>
     *
     * @throws ConfigException
     */
    public function getOutputFormatProperties(string $name, array $properties): array
    {
        // formats are read once for all the properties
        $formats = (array) $this->get('output.formats');
        $values = [];
        foreach ($properties as $property) {
            $values[$property] = self::findOutputFormatProperty($formats, $name, $property);
        }

        return $values;
    }

    /**
     * Returns the property value of an output format, from the given formats.
     *
     * @param array<mixed> $formats
     *
     * @return string|array<int, string>|null
     *
     * @throws ConfigException
     */
    private static function findOutputFormatProperty(array $formats, string $name, string $property): string|array|null
    {
        $properties = array_column($formats, $property, 'name');
        if (empty($properties)) {
            throw new ConfigException(\sprintf('Property "%s" is not defined for format "%s".', $property, $name));
        }

        return $properties[$name] ?? null;
    }

    /*
     * Assets helpers.
     */

    /**
     * Returns asset image widths.
     *
     * @return array<int, int>
     */
    public function getAssetsImagesWidths(): array
    {
        return $this->get('assets.images.responsive.widths');
    }

    /**
     * Returns asset image sizes.
     *
     * @return array<string, string>
     */
    public function getAssetsImagesSizes(): array
    {
        return $this->get('assets.images.responsive.sizes');
    }

    /**
     * Returns asset image densities.
     *
     * @return array<int, int|float>
     */
    public function getAssetsImagesDensities(): array
    {
        return $this->get('assets.images.responsive.densities');
    }

    /*
     * Theme helpers.
     */

    /**
     * Returns theme(s) as an array.
     *
     * @return array<int, string>|null
     */
    public function getTheme(): ?array
    {
        if ($themes = $this->get('theme')) {
            if (\is_array($themes)) {
                return $themes;
            }

            return [$themes];
        }

        return null;
    }

    /**
     * Has a (valid) theme(s)?
     *
     * @throws ConfigException
     */
    public function hasTheme(): bool
    {
        if ($themes = $this->getTheme()) {
            foreach ($themes as $theme) {
                if (!Util\File::getFS()->exists($this->getThemeDirPath($theme, 'layouts')) && !Util\File::getFS()->exists(Util::joinFile($this->getThemesPath(), $theme, 'config.yml'))) {
                    $requirer = $this->getThemeRequirer($theme);

                    throw new ConfigException(\sprintf('Theme "%s"%s not found. Did you forgot to install it?', $theme, $requirer !== null ? \sprintf(' (required by theme "%s")', $requirer) : ''));
                }
            }

            return true;
        }

        return false;
    }

    /**
     * Returns the name of the theme requiring a theme (in the `theme` option of its configuration),
     * or null if the theme is set by the site configuration.
     */
    private function getThemeRequirer(string $theme): ?string
    {
        if (\in_array($theme, (array) ($this->site['theme'] ?? []), true)) {
            return null;
        }
        foreach ($this->getTheme() ?? [] as $name) {
            try {
                $config = self::loadFile(Util::joinFile($this->getThemesPath(), $name, 'config.yml'), true);
            } catch (ConfigException) {
                continue;
            }
            if ($name !== $theme && \in_array($theme, (array) ($config['theme'] ?? []), true)) {
                return $name;
            }
        }

        return null;
    }

    /**
     * Returns the path of a specific theme's directory.
     * ("layouts" by default).
     */
    public function getThemeDirPath(string $theme, string $dir = 'layouts'): string
    {
        return Util::joinFile($this->getThemesPath(), $theme, $dir);
    }

    /*
     * Language helpers.
     */

    /**
     * Returns an array of available languages.
     *
     * @return array<int, array<string, mixed>>
     *
     * @throws ConfigException
     */
    public function getLanguages(): array
    {
        if ($this->languages !== null) {
            return $this->languages;
        }
        $languages = array_filter((array) $this->get('languages'), function ($language) {
            return !(isset($language['enabled']) && $language['enabled'] === false);
        });
        if (!\is_int(array_search($this->getLanguageDefault(), array_column($languages, 'code')))) {
            throw new ConfigException(\sprintf('The default language "%s" is not listed in "languages".', $this->getLanguageDefault()));
        }
        $this->languages = $languages;

        return $this->languages;
    }

    /**
     * Returns the default language code (ie: "en", "fr-FR", etc.).
     *
     * @throws ConfigException
     */
    public function getLanguageDefault(): string
    {
        // read once
        $language = $this->get('language');
        if (!$language) {
            throw new ConfigException('There is no default "language" key.');
        }
        if (\is_array($language)) {
            if (!($language['code'] ?? null)) {
                throw new ConfigException('There is no "language.code" key.');
            }

            return $language['code'];
        }

        return $language;
    }

    /**
     * Returns a language code index.
     *
     * @throws ConfigException
     */
    public function getLanguageIndex(string $code): int
    {
        $array = array_column($this->getLanguages(), 'code');
        if (false === $index = array_search($code, $array)) {
            throw new ConfigException(\sprintf('The language code "%s" is not defined.', $code));
        }

        return $index;
    }

    /**
     * Returns the index of a language code in the `languages` configuration (disabled languages included),
     * used to read its localized configuration (`languages.<index>.config`).
     *
     * @throws ConfigException
     */
    private function getLanguageConfigIndex(string $code): int
    {
        // enabled languages, indexed by their position in the `languages` configuration
        foreach ($this->getLanguages() as $index => $language) {
            if (($language['code'] ?? null) === $code) {
                return $index;
            }
        }

        throw new ConfigException(\sprintf('The language code "%s" is not defined.', $code));
    }

    /**
     * Returns the localized configuration keys that are ignored (see `NOT_LOCALIZABLE_KEYS`), indexed by language code.
     *
     * @return array<string, list<string>>
     */
    public function getIgnoredLocalizedKeys(): array
    {
        $ignored = [];
        foreach ((array) $this->get('languages') as $index => $language) {
            if (!\is_array($language) || !isset($language['code']) || !\is_array($language['config'] ?? null)) {
                continue;
            }
            foreach (self::NOT_LOCALIZABLE_KEYS as $key) {
                if ($this->hasData("languages.$index.config.$key")) {
                    $ignored[(string) $language['code']][] = $key;
                }
            }
        }

        return $ignored;
    }

    /**
     * Returns the property value of a (specified or the default) language.
     *
     * @throws ConfigException
     */
    public function getLanguageProperty(string $property, ?string $code = null): string
    {
        $code = $code ?? $this->getLanguageDefault();
        $properties = array_column($this->getLanguages(), $property, 'code');
        if (empty($properties)) {
            throw new ConfigException(\sprintf('Property "%s" is not defined for language "%s".', $property, $code));
        }

        return $properties[$code];
    }

    /*
     * Cache helpers.
     */

    /**
     * Is cache dir is absolute to system files
     * or relative to project destination?
     */
    public function isCacheDirIsAbsolute(): bool
    {
        $path = (string) $this->get('cache.dir');
        if (Util\File::getFS()->isAbsolutePath($path)) {
            return true;
        }

        return false;
    }

    /*
     * Private functions.
     */

    /**
     * Returns the default value of a configuration key, if any.
     */
    private function getDefault(string $key): mixed
    {
        try {
            return $this->default->has($key) ? $this->default->get($key) : null;
        } catch (DataException) {
            return null;
        }
    }

    /**
     * Set configuration from environment variables starting with "CECIL_" (only the given key and its sub-keys, if set).
     */
    private function setFromEnv(?string $only = null): void
    {
        foreach ($this->getEnvConfig() as $key => $value) {
            if ($only !== null && $key !== $only && !str_starts_with($key, "$only.")) {
                continue;
            }
            $current = $this->data->has($key) ? $this->data->get($key) : null;
            $this->data->set($key, Merger::mergeValues($current, $value, self::IMPORT_REPLACE, $key));
        }
    }

    /**
     * Returns configuration from environment variables starting with "CECIL_", indexed by configuration key
     * (ie: `CECIL_PAGES_DIR` -> `pages.dir`).
     *
     * @return array<string, mixed>
     */
    private function getEnvConfig(): array
    {
        $config = [];
        foreach (array_merge(getenv() ?: [], $_ENV) as $key => $value) {
            if (str_starts_with((string) $key, 'CECIL_')) {
                $configKey = str_replace(['cecil_', '_'], ['', '.'], strtolower((string) $key));
                $config[$configKey] = $this->castSetValue($value, $configKey);
            }
        }

        return $config;
    }

    /**
     * Casts a value given as string (ie: by an environment variable), according to the default value of the key:
     * - to a number, if the default value is a number;
     * - to a boolean, if possible;
     * - to a number, if the default value is null (ie: `cache.assets.ttl`).
     *
     * @param mixed $value
     *
     * @return bool|int|float|mixed
     */
    private function castSetValue($value, ?string $key = null)
    {
        $defaultType = $key !== null ? $this->getDefaultType($key) : null;
        $isNumeric = \is_string($value) && is_numeric($value);

        if ($defaultType === 'number' && $isNumeric) {
            return self::toNumber($value);
        }

        $filteredValue = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        if ($filteredValue !== null) {
            return $filteredValue;
        }

        if ($defaultType === 'null' && $isNumeric) {
            return self::toNumber($value);
        }

        return $value;
    }

    /**
     * Returns the type of the default value of a configuration key (`number`, `null` or `other`),
     * or null if the key doesn't exist in the default configuration.
     */
    private function getDefaultType(string $key): ?string
    {
        try {
            if (!$this->default->has($key)) {
                return null;
            }
        } catch (DataException) {
            return null;
        }
        $default = $this->default->get($key);

        return match (true) {
            $default === null                       => 'null',
            \is_int($default) || \is_float($default) => 'number',
            default                                 => 'other',
        };
    }

    /**
     * Converts a numeric string to an integer or a float.
     */
    private static function toNumber(string $value): int|float
    {
        return preg_match('/^-?\d+$/', $value) ? (int) $value : (float) $value;
    }

    /**
     * Validate the configuration.
     *
     * @throws ConfigException
     */
    private function validate(): void
    {
        // structural validation of well-defined sections
        $this->validateSchema();

        // default language must be valid
        if (!preg_match('/^' . Config::LANG_CODE_PATTERN . '$/', $this->getLanguageDefault())) {
            throw new ConfigException(\sprintf('Default language code "%s" is not valid (e.g.: "language: fr-FR").', $this->getLanguageDefault()));
        }
    }

    /**
     * Validates well-defined configuration sections against a schema.
     * Only targeted sections are processed: the rest of the configuration stays open
     * (menus, taxonomies, custom variables, etc.).
     *
     * @throws ConfigException
     */
    private function validateSchema(): void
    {
        $processor = new Processor();
        $schemas = $this->getSchemas();
        foreach ($schemas as $key => $schema) {
            if (!$this->has($key)) {
                continue;
            }
            try {
                $processor->process($schema, $this->get($key));
            } catch (ValidationException $e) {
                throw new ConfigException(self::schemaErrorMessage($key, $e), previous: $e);
            }
        }
        // localized configuration: the effective value of each language (global value overridden by the localized one) is validated
        foreach ((array) $this->get('languages') as $index => $language) {
            if (!\is_array($language) || !\is_array($language['config'] ?? null)) {
                continue;
            }
            foreach ($schemas as $key => $schema) {
                $keyLang = "languages.$index.config.$key";
                if (!$this->hasData($keyLang)) {
                    continue;
                }
                $value = $this->get($key);
                $localized = $this->data->get($keyLang);
                try {
                    $processor->process($schema, $value === null ? $localized : Merger::mergeValues($value, $localized, self::IMPORT_REPLACE, $key));
                } catch (ValidationException $e) {
                    throw new ConfigException(self::schemaErrorMessage($keyLang, $e), previous: $e);
                }
            }
        }
    }

    /**
     * Is the key exists in the effective configuration (false if a parent key is not an array)?
     */
    private function hasData(string $key): bool
    {
        try {
            return $this->data->has($key);
        } catch (DataException) {
            return false;
        }
    }

    /**
     * Returns the message of a schema validation error, with the path of each item from the root of the configuration.
     */
    private static function schemaErrorMessage(string $key, ValidationException $e): string
    {
        $messages = [];
        foreach ($e->getMessageObjects() as $message) {
            $message->path = array_merge(explode('.', $key), $message->path);
            if ($message->code === Message::FailedAssertion) {
                $messages[] = \sprintf("Invalid '%s': %s", implode("\u{a0}›\u{a0}", $message->path), $message->variables['assertion'] ?? '');
                continue;
            }
            $messages[] = $message->toString();
        }

        return implode("\n", $messages);
    }

    /**
     * Returns the validation schemas indexed by configuration key.
     *
     * @return array<string, Schema>
     */
    private function getSchemas(): array
    {
        return [
            // main site options
            'title'        => Expect::string(),
            'baseline'     => Expect::string(),
            'baseurl'      => Expect::string(),
            'canonicalurl' => Expect::bool(),
            'description'  => Expect::string(),
            // site author: `author: <name>` shorthand or a structure (used by metatags, feeds and structured data)
            'author' => Expect::anyOf(
                Expect::string(),
                self::open([
                    'name'      => Expect::string(),
                    'firstname' => Expect::string(),
                    'lastname'  => Expect::string(),
                    'url'       => Expect::string(),
                    'email'     => Expect::string(),
                    'image'     => Expect::string(),
                    'avatar'    => Expect::string(),
                    'title'     => Expect::string(),
                    'type'      => Expect::string(),
                ])
            )->nullable(),
            // default image of the site (path of an asset or URL), used by Open Graph, social networks cards and structured data
            'image' => Expect::string()->nullable(),
            // social networks, indexed by name (e.g. `twitter`, `mastodon`, `facebook`): each `url` adds a `rel=me` link
            'social' => Expect::arrayOf(
                self::open([
                    'url'      => Expect::string(),
                    'username' => Expect::string(),
                    'site'     => Expect::string(),
                    'creator'  => Expect::string(),
                    'id'       => Expect::anyOf(Expect::string(), Expect::int()),
                ]),
                Expect::string()
            )->nullable(),
            // menus, indexed by name: each entry must define an `id` (other properties override the entry, `enabled: false` removes it)
            'menus' => Expect::arrayOf(
                Expect::arrayOf(
                    self::open([
                        'id'      => Expect::string()->required()->assert(fn ($value) => trim((string) $value) !== '', 'Menu entry "id" must not be empty.'),
                        'name'    => Expect::string(),
                        'url'     => Expect::string(),
                        'weight'  => Expect::int(),
                        'enabled' => Expect::bool(),
                    ])
                ),
                Expect::string()
            )->nullable(),
            // vocabularies, paired by plural and singular name (`disabled` to disable a vocabulary)
            'taxonomies' => Expect::arrayOf(
                Expect::string()->assert(fn ($value) => trim((string) $value) !== '', 'Vocabulary singular name must not be empty.'),
                Expect::string()
            )->nullable(),
            // SEO and social meta tags options (custom options are allowed, e.g. for themes)
            'metatags' => self::open([
                'title' => self::open([
                    'divider'    => Expect::string(),
                    'only'       => Expect::bool(),
                    'pagination' => self::open([
                        'shownumber' => Expect::bool(),
                        'label'      => Expect::string(),
                    ]),
                ]),
                'robots'  => Expect::string(),
                'favicon' => self::toggle([
                    'image' => Expect::string(),
                    // sizes (in pixels) by `rel` variant (e.g. `icon`, `apple-touch-icon`)
                    'sizes' => Expect::arrayOf(Expect::listOf(Expect::int()->min(1)), Expect::string()),
                ]),
                'navigation' => Expect::bool(),
                'image'      => Expect::bool(),
                'og'         => Expect::bool(),
                // articles' section(s): a section or a list of sections
                'articles' => Expect::anyOf(Expect::string(), Expect::listOf('string')),
                'twitter'  => Expect::bool(),
                'mastodon' => Expect::bool(),
                'dc'       => Expect::bool(),
                // JSON-LD structured data (`jsonld` is the legacy name of `data`)
                'data'   => self::metatagsData(),
                'jsonld' => self::metatagsData(),
            ]),
            // `theme: <name>` shorthand or a list of theme names
            'theme' => Expect::anyOf(
                Expect::string(),
                Expect::listOf('string')
            ),
            // `cache: true|false` shorthand or a structure with a non-empty `dir` when enabled
            'cache' => Expect::anyOf(
                Expect::bool(),
                self::open([
                    'enabled' => Expect::bool(),
                    'dir'     => Expect::string(),
                    'assets'  => self::open([
                        'ttl'    => Expect::int()->nullable(),
                        'remote' => self::open([
                            'ttl' => Expect::int()->nullable(),
                        ]),
                    ]),
                    'templates'    => self::toggle(),
                    'translations' => self::toggle(),
                ])->assert(
                    fn ($cache) => $cache->enabled === false || trim((string) ($cache->dir ?? '')) !== '',
                    'The cache directory (`cache.dir`) must not be empty when cache is enabled.'
                )
            ),
            // extensions loading options (entries of extensions maps are validated by the extensions loader, according to `extensions.strict`)
            'extensions' => self::open([
                'strict'      => Expect::bool()->nullable(),
                'autoload'    => Expect::arrayOf(Expect::string(), Expect::string()),
                'subscribers' => Expect::array(),
                'plugins'     => Expect::array(),
            ]),
            // output directory and post processors
            'output.dir'            => Expect::string(),
            'output.postprocessors' => Expect::array(),
            // each output format must define a unique `name` and a `mediatype`
            'output.formats' => Expect::arrayOf(
                self::open([
                    'name'      => Expect::string()->required()->assert(fn ($value) => trim((string) $value) !== '', 'Output format "name" must not be empty.'),
                    'mediatype' => Expect::string()->required()->assert(fn ($value) => trim((string) $value) !== '', 'Output format "mediatype" must not be empty.'),
                    'rel'       => Expect::string(),
                    'subpath'   => Expect::string(),
                    'filename'  => Expect::string(),
                    'extension' => Expect::string(),
                    'exclude'   => Expect::listOf('string'),
                ])
            )->assert(
                fn (array $formats) => self::hasUniqueValues($formats, 'name'),
                'Output formats names must be unique.'
            ),
            // formats applied by page type (each type accepts a list of format names)
            'output.pagetypeformats' => self::open([
                'page'       => Expect::listOf('string'),
                'homepage'   => Expect::listOf('string'),
                'section'    => Expect::listOf('string'),
                'vocabulary' => Expect::listOf('string'),
                'term'       => Expect::listOf('string'),
            ]),
            // main language: `language: <code>` shorthand or a structure (a missing or invalid code is reported by `validate()`)
            'language' => Expect::anyOf(
                Expect::scalar(),
                self::open([
                    'code'   => Expect::string(),
                    'prefix' => Expect::bool(),
                ])
            ),
            // each language must define a valid `code` and a valid `locale` (duplicate codes are reported by the site doctor)
            'languages' => Expect::listOf(
                self::open([
                    'code'    => Expect::string()->required()->pattern(Config::LANG_CODE_PATTERN),
                    'name'    => Expect::string(),
                    'locale'  => Expect::string()->required()->pattern(Config::LANG_LOCALE_PATTERN),
                    'enabled' => Expect::bool(),
                ])
            ),
            // date formatting options
            'date' => self::open([
                'format'   => Expect::string(),
                'timezone' => Expect::string(),
            ]),
            // pages management options
            'pages' => self::open([
                'dir'    => Expect::string(),
                'ext'    => Expect::listOf('string'),
                'prefix' => self::open([
                    'separator' => Expect::listOf('string'),
                ]),
                'exclude' => Expect::listOf('string'),
                // `sortby: <variable>` shorthand or a structure
                'sortby' => Expect::anyOf(
                    Expect::string(),
                    self::open([
                        'variable'   => Expect::string(),
                        'desc_title' => Expect::bool(),
                        'reverse'    => Expect::bool(),
                    ])
                ),
                'pagination' => self::toggle([
                    'max'  => Expect::int()->min(1),
                    'path' => Expect::string(),
                ]),
                'frontmatter' => Expect::anyOf('yaml', 'ini', 'toml', 'json'),
                'converter'   => Expect::string(),
                'body'        => self::open([
                    'parser'    => Expect::string(),
                    'toc'       => Expect::listOf('string'),
                    'anchors'   => Expect::anyOf(Expect::bool(), Expect::listOf('string')),
                    'highlight' => self::toggle([
                        'engine' => Expect::string(),
                    ]),
                    'images' => self::open([
                        'formats'            => Expect::listOf('string'),
                        // a width in pixels (`0` to disable), a boolean is still accepted (legacy usage, ignored)
                        'resize'             => Expect::anyOf(Expect::int()->min(0), Expect::bool()),
                        'responsive'         => Expect::anyOf(Expect::bool(), 'width', 'density'),
                        'lazy'               => Expect::bool(),
                        'decoding'           => Expect::bool(),
                        'caption'            => Expect::bool(),
                        'placeholder'        => Expect::string(),
                        'class'              => Expect::string(),
                        'dark_suffix'        => Expect::string()->nullable(),
                        'mobile_suffix'      => Expect::string()->nullable(),
                        'mobile_media_query' => Expect::string(),
                        'remote'             => self::toggle([
                            'fallback' => Expect::string(),
                        ]),
                    ]),
                    'links' => self::open([
                        'embed' => self::toggle([
                            'video' => Expect::listOf('string'),
                            'audio' => Expect::listOf('string'),
                        ]),
                        'external' => self::open([
                            'blank'      => Expect::bool(),
                            'noopener'   => Expect::bool(),
                            'noreferrer' => Expect::bool(),
                            'nofollow'   => Expect::bool(),
                        ]),
                    ]),
                    'excerpt' => self::open([
                        'separator' => Expect::string(),
                        'capture'   => Expect::anyOf('before', 'after'),
                    ]),
                ]),
                'generators' => Expect::array(),
                // front matter validation mode
                'validation' => Expect::anyOf(false, 'warning', 'error', 'strict'),
                // front matter schemas, indexed by section or by page (`*` for all pages): each field is defined by its type or by a map of rules (recursive with `fields` and `items`)
                'schema' => Expect::arrayOf(
                    Expect::arrayOf(PageSchema::definition(), Expect::string()),
                    Expect::string()
                )->nullable(),
            ]),
            // default pages, indexed by ID: each published page must define a `path` (other keys are front matter variables)
            'pages.default' => Expect::arrayOf(
                Expect::structure([
                    'path'         => Expect::anyOf(Expect::string(), Expect::int()),
                    'published'    => Expect::bool(),
                    'excluded'     => Expect::bool(),
                    'exclude'      => Expect::bool(),
                    'multilingual' => Expect::bool(),
                    'uglyurl'      => Expect::bool(),
                    'output'       => Expect::anyOf(Expect::string(), Expect::listOf('string')),
                ])->otherItems(Expect::mixed())->assert(
                    fn ($page) => $page->published === false || $page->path !== null,
                    'A published default page must define a `path`.'
                ),
                Expect::anyOf(Expect::string(), Expect::int())
            ),
            // data files options
            'data' => self::open([
                'dir'  => Expect::string(),
                'ext'  => Expect::listOf('string'),
                'load' => Expect::bool(),
            ]),
            // assets options
            'assets' => self::open([
                'dir'         => Expect::string(),
                'target'      => Expect::string(),
                'fingerprint' => Expect::bool(),
                'compile'     => self::open([
                    'style' => Expect::string()->assert(
                        fn ($value) => \in_array(strtolower((string) $value), ['expanded', 'compressed'], true),
                        'The compilation style must be "expanded" or "compressed".'
                    ),
                    'import'    => Expect::listOf('string'),
                    'sourcemap' => Expect::bool(),
                    'variables' => Expect::array(),
                ]),
                'minify' => Expect::bool(),
                'remote' => self::open([
                    'useragent' => Expect::arrayOf(Expect::string(), Expect::string()),
                    'timeout'   => Expect::int()->min(0),
                ]),
                'images' => self::open([
                    'optimize'   => self::toggle(),
                    'quality'    => Expect::int()->min(0)->max(100),
                    'responsive' => self::open([
                        'widths'    => Expect::listOf(Expect::int()->min(1)),
                        'sizes'     => Expect::arrayOf(Expect::string(), Expect::string()),
                        'densities' => Expect::listOf(Expect::type('int|float')->min(1)),
                    ]),
                    'cdn' => self::toggle([
                        'url'       => Expect::string(),
                        'svg'       => Expect::bool(),
                        'remote'    => Expect::bool(),
                        'account'   => Expect::string(),
                        'canonical' => Expect::bool(),
                    ]),
                ]),
            ]),
            // static files options
            'static' => self::open([
                'dir'     => Expect::string(),
                'target'  => Expect::string(),
                'exclude' => Expect::listOf('string'),
                'load'    => Expect::bool(),
            ]),
            // layouts and templates options
            'layouts' => self::open([
                'dir' => Expect::string(),
                // `null` to use the template extension based strategy
                'autoescape' => Expect::anyOf(Expect::bool(), Expect::string())->nullable(),
                'images'     => self::open([
                    'formats'            => Expect::listOf('string'),
                    'responsive'         => Expect::anyOf(Expect::bool(), 'width', 'density'),
                    'placeholder'        => Expect::string(),
                    'dark_suffix'        => Expect::string()->nullable(),
                    'mobile_suffix'      => Expect::string()->nullable(),
                    'mobile_media_query' => Expect::string(),
                ]),
                'highlight' => self::open([
                    'engine' => Expect::string(),
                ]),
                'translations' => self::open([
                    'dir'     => Expect::string(),
                    'formats' => Expect::arrayOf(
                        self::open([
                            'loader' => Expect::string(),
                            'ext'    => Expect::listOf('string'),
                        ]),
                        Expect::string()
                    ),
                ]),
                'extensions' => Expect::array(),
                'components' => self::open([
                    'dir' => Expect::string(),
                    'ext' => Expect::string(),
                ]),
                'sections' => Expect::arrayOf(Expect::string(), Expect::string()),
            ]),
            // `optimize: true|false` shorthand or a structure enabling optimization by file type
            'optimize' => self::toggle([
                'html'   => self::toggle(['ext' => Expect::listOf('string')]),
                'css'    => self::toggle(['ext' => Expect::listOf('string')]),
                'js'     => self::toggle(['ext' => Expect::listOf('string')]),
                'images' => self::toggle(['ext' => Expect::listOf('string')]),
            ]),
            // local preview server custom HTTP headers
            'server.headers' => Expect::listOf(
                self::open([
                    'path'    => Expect::string()->required(),
                    'headers' => Expect::listOf(
                        self::open([
                            'key'   => Expect::string()->required(),
                            'value' => Expect::scalar()->required(),
                        ])
                    )->required(),
                ])
            ),
        ];
    }

    /**
     * Returns an open structure schema: declared items are validated, other items are allowed.
     *
     * @param array<string, Schema> $items
     */
    private static function open(array $items): Structure
    {
        return Expect::structure($items)->otherItems(Expect::mixed());
    }

    /**
     * Returns the schema of an option that can be enabled or disabled:
     * `<option>: true|false` shorthand, or an open structure with an `enabled` key and the given items.
     *
     * @param array<string, Schema> $items
     */
    private static function toggle(array $items = []): AnyOf
    {
        return Expect::anyOf(
            Expect::bool(),
            self::open(['enabled' => Expect::bool()] + $items)
        );
    }

    /**
     * Returns the schema of the JSON-LD structured data options (`metatags.data`):
     * `data: true|false` shorthand, or an open structure with an `enabled` key and the options.
     */
    private static function metatagsData(): AnyOf
    {
        return self::toggle([
            'article'   => Expect::string(),
            'publisher' => self::open([
                'type'   => Expect::string(),
                'name'   => Expect::string(),
                'logo'   => Expect::string(),
                'url'    => Expect::string(),
                'sameAs' => Expect::listOf('string'),
            ]),
        ]);
    }

    /**
     * Checks that the items of a list (validated as structures) have unique values for the given key.
     *
     * @param array<int|string, object> $items
     */
    private static function hasUniqueValues(array $items, string $key): bool
    {
        $values = array_filter(array_column($items, $key), fn ($value) => $value !== null);

        return \count($values) === \count(array_unique($values));
    }
}
