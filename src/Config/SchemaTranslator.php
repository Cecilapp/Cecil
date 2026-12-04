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

namespace Cecil\Config;

use Cecil\Config;
use Cecil\Util;
use Symfony\Component\Translation\Loader\LoaderInterface;
use Symfony\Component\Translation\Translator;

/**
 * Front matter schemas translator.
 *
 * Translates the `label` and `description` rules of the front matter schemas (`pages.schema`), which describe the fields
 * to the tools that edit the front matter (e.g. Cecil Desktop), in a language of the site.
 *
 * The text of a rule, as written in the schema, is the key of its translation in the `schemas` domain:
 * `schemas.<locale>.<ext>` files of the `translations` directories of the themes and of the site
 * (a theme overrides the themes after it in the list, the site overrides the themes).
 * A text without translation is kept as written.
 */
final class SchemaTranslator
{
    /**
     * Domain of the translations, ie: name of the translation files (`schemas.<locale>.<ext>`).
     */
    public const string DOMAIN = 'schemas';

    /**
     * Translated rules of a field.
     */
    public const array RULES = ['label', 'description'];

    /** @var array<string, Translator> Translators, indexed by locale */
    private array $translators = [];

    public function __construct(private Config $config)
    {
    }

    /**
     * Returns the front matter schemas (`pages.schema`, indexed by section or by page) with the `label` and `description`
     * rules of their fields translated in the given language (the default language if null), recursively (`fields` and `items`).
     *
     * @param array<string, mixed> $schemas
     *
     * @return array<string, mixed>
     */
    public function translateSchemas(array $schemas, ?string $language = null): array
    {
        return array_map(fn ($fields) => \is_array($fields) ? $this->translateFields($fields, $language) : $fields, $schemas);
    }

    /**
     * Returns fields definitions with their `label` and `description` rules translated in the given language
     * (the default language if null), recursively (`fields` and `items`).
     *
     * @param array<string, mixed> $fields
     *
     * @return array<string, mixed>
     */
    public function translateFields(array $fields, ?string $language = null): array
    {
        return array_map(fn ($field) => \is_array($field) ? $this->translateField($field, $language) : $field, $fields);
    }

    /**
     * Returns the texts to translate of the front matter schemas (`pages.schema`, indexed by section or by page):
     * the `label` and `description` rules of their fields, recursively (`fields` and `items`), without duplicates.
     *
     * @param array<string, mixed> $schemas
     *
     * @return list<string>
     */
    public static function texts(array $schemas): array
    {
        $texts = [];
        $collect = function (array $fields) use (&$collect, &$texts): void {
            foreach ($fields as $field) {
                if (!\is_array($field)) {
                    continue;
                }
                foreach (self::RULES as $rule) {
                    if (\is_string($field[$rule] ?? null) && trim($field[$rule]) !== '') {
                        $texts[$field[$rule]] = true;
                    }
                }
                if (\is_array($field['fields'] ?? null)) {
                    $collect($field['fields']);
                }
                if (\is_array($field['items'] ?? null)) {
                    $collect([$field['items']]);
                }
            }
        };
        foreach ($schemas as $fields) {
            if (\is_array($fields)) {
                $collect($fields);
            }
        }

        return array_map('strval', array_keys($texts));
    }

    /**
     * Returns the translation of a text of a schema in the given language (the default language if null),
     * or the text itself if it has no translation.
     */
    public function trans(string $text, ?string $language = null): string
    {
        if (trim($text) === '') {
            return $text;
        }

        return $this->getTranslator($this->getLocale($language))->trans($text, [], self::DOMAIN);
    }

    /**
     * Translates the rules of a field definition, and of its nested fields.
     *
     * @param array<string, mixed> $field
     *
     * @return array<string, mixed>
     */
    private function translateField(array $field, ?string $language): array
    {
        foreach (self::RULES as $rule) {
            if (\is_string($field[$rule] ?? null)) {
                $field[$rule] = $this->trans($field[$rule], $language);
            }
        }
        if (\is_array($field['fields'] ?? null)) {
            $field['fields'] = $this->translateFields($field['fields'], $language);
        }
        if (\is_array($field['items'] ?? null)) {
            $field['items'] = $this->translateField($field['items'], $language);
        }

        return $field;
    }

    /**
     * Returns the locale of a language: its `locale` property, or its code if it is not a language of the site.
     */
    private function getLocale(?string $language): string
    {
        $language ??= $this->config->getLanguageDefault();
        $locales = array_column($this->config->getLanguages(), 'locale', 'code');

        return (string) ($locales[$language] ?? $language);
    }

    /**
     * Returns the translator of a locale, with the translations of the themes and of the site.
     * There is no fallback locale: a text without translation is kept as written.
     */
    private function getTranslator(string $locale): Translator
    {
        if (isset($this->translators[$locale])) {
            return $this->translators[$locale];
        }
        $translator = new Translator($locale);
        $formats = $this->config->getTranslationsFormats();
        foreach ($formats as $format => $config) {
            if (is_a($config['loader'], LoaderInterface::class, true)) {
                $translator->addLoader($format, new $config['loader']());
            }
        }
        // a resource overrides the resources added before it
        $dirs = [];
        foreach (array_reverse($this->config->getTheme() ?? []) as $theme) {
            $dirs[] = $this->config->getThemeDirPath($theme, 'translations');
        }
        $dirs[] = $this->config->getTranslationsPath();
        foreach ($dirs as $dir) {
            $this->addResources($translator, $dir, $locale, $formats);
        }

        return $this->translators[$locale] = $translator;
    }

    /**
     * Adds the translation files of a locale found in a directory: `schemas.<locale>.<ext>`, and `schemas.<language>.<ext>`
     * for a locale with a region (ie: `schemas.fr.yaml`, then `schemas.fr_FR.yaml` for `fr_FR`).
     *
     * @param array<string, array{loader: string, ext: array<string>}> $formats
     */
    private function addResources(Translator $translator, string $dir, string $locale, array $formats): void
    {
        $locales = [$locale];
        if (\strlen($locale) > 2) {
            array_unshift($locales, substr($locale, 0, 2));
        }
        foreach ($locales as $fileLocale) {
            foreach ($formats as $format => $config) {
                foreach ($config['ext'] as $ext) {
                    $file = Util::joinFile($dir, \sprintf('%s.%s.%s', self::DOMAIN, $fileLocale, $ext));
                    if (is_file($file)) {
                        $translator->addResource($format, $file, $locale, self::DOMAIN);
                    }
                }
            }
        }
    }
}
