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

/**
 * URL context class.
 *
 * Configuration values used to build URLs and output paths,
 * read once from the configuration instead of once per URL.
 *
 * Created by the Builder for each build (see Builder::getUrlContext()):
 * the configuration should not change while a build is running.
 * Each value is read on first use, so a missing or invalid value
 * only throws where it was read before.
 */
class UrlContext
{
    /** Canonical URL enabled */
    private ?bool $canonical = null;

    /** Base URL without trailing slash */
    private ?string $baseurl = null;

    /** Path of the base URL (e.g.: "/test"), or empty string */
    private ?string $basepath = null;

    /** Path of the base URL without slashes (e.g.: "test"), or empty string */
    private ?string $basepathPrefix = null;

    /** Default language code */
    private ?string $languageDefault = null;

    /** URLs of the default language prefixed with its code */
    private ?bool $languagePrefix = null;

    /** @var array<string, array{subpath: string, filename: string, extension: string}> String properties of output formats, by format name */
    private array $outputFormats = [];

    public function __construct(private readonly Config $config)
    {
    }

    /**
     * Returns the configuration the values are read from.
     */
    public function getConfig(): Config
    {
        return $this->config;
    }

    /**
     * Is canonical URL enabled?
     */
    public function isCanonical(): bool
    {
        return $this->canonical ??= $this->config->isEnabled('canonicalurl');
    }

    /**
     * Returns the base URL without its trailing slash (e.g.: "https://example.com/test").
     */
    public function getBaseurl(): string
    {
        return $this->baseurl ??= rtrim((string) $this->config->get('baseurl'), '/');
    }

    /**
     * Returns the path of the base URL (e.g.: "/test"), or an empty string.
     */
    public function getBasepath(): string
    {
        if ($this->basepath === null) {
            $this->basepath = '';
            $basepath = parse_url((string) $this->config->get('baseurl'), PHP_URL_PATH);
            if (\is_string($basepath) && $basepath != '/') {
                $this->basepath = '/' . trim($basepath, '/');
            }
        }

        return $this->basepath;
    }

    /**
     * Returns the path of the base URL without slashes (e.g.: "test"), or an empty string.
     */
    public function getBasepathPrefix(): string
    {
        return $this->basepathPrefix ??= trim((string) parse_url((string) $this->config->get('baseurl'), PHP_URL_PATH), '/');
    }

    /**
     * Returns the default language code.
     */
    public function getLanguageDefault(): string
    {
        return $this->languageDefault ??= $this->config->getLanguageDefault();
    }

    /**
     * Are URLs of the default language prefixed with its code?
     */
    public function isLanguagePrefix(): bool
    {
        return $this->languagePrefix ??= $this->config->isEnabled('language.prefix');
    }

    /**
     * Returns `subpath`, `filename` and `extension` properties of an output format (empty string if not defined).
     *
     * @return array{subpath: string, filename: string, extension: string}
     */
    public function getOutputFormatStrings(string $format): array
    {
        if (!isset($this->outputFormats[$format])) {
            $properties = $this->config->getOutputFormatProperties($format, ['subpath', 'filename', 'extension']);
            $this->outputFormats[$format] = [
                'subpath'   => \is_string($properties['subpath']) ? $properties['subpath'] : '',
                'filename'  => \is_string($properties['filename']) ? $properties['filename'] : '',
                'extension' => \is_string($properties['extension']) ? $properties['extension'] : '',
            ];
        }

        return $this->outputFormats[$format];
    }
}
