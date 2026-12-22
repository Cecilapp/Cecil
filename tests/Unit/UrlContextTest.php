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
use Cecil\UrlContext;
use PHPUnit\Framework\TestCase;

class UrlContextTest extends TestCase
{
    public function testValuesMatchTheConfiguration(): void
    {
        foreach (
            [
                'https://example.com/'          => ['https://example.com', '', ''],
                'https://example.com'           => ['https://example.com', '', ''],
                'https://demo.cecil.app/test/'  => ['https://demo.cecil.app/test', '/test', 'test'],
                'https://demo.cecil.app/a/b'    => ['https://demo.cecil.app/a/b', '/a/b', 'a/b'],
            ] as $baseurl => [$expectedBaseurl, $expectedBasepath, $expectedPrefix]
        ) {
            $config = new Config(['baseurl' => $baseurl, 'canonicalurl' => true]);
            $context = new UrlContext($config);

            self::assertSame($config, $context->getConfig());
            self::assertTrue($context->isCanonical(), $baseurl);
            self::assertSame($expectedBaseurl, $context->getBaseurl(), $baseurl);
            self::assertSame($expectedBasepath, $context->getBasepath(), $baseurl);
            self::assertSame($expectedPrefix, $context->getBasepathPrefix(), $baseurl);
        }
    }

    public function testLanguageValuesMatchTheConfiguration(): void
    {
        $languages = [
            ['code' => 'fr', 'name' => 'Français', 'locale' => 'fr_FR'],
            ['code' => 'en', 'name' => 'English', 'locale' => 'en_US'],
        ];
        $context = new UrlContext(new Config(['language' => 'fr', 'languages' => $languages]));
        self::assertSame('fr', $context->getLanguageDefault());
        self::assertFalse($context->isLanguagePrefix());
        self::assertFalse($context->isCanonical());

        $context = new UrlContext(new Config(['language' => ['code' => 'en', 'prefix' => true], 'languages' => $languages]));
        self::assertSame('en', $context->getLanguageDefault());
        self::assertTrue($context->isLanguagePrefix());
    }

    public function testOutputFormatStrings(): void
    {
        $config = new Config();
        $context = new UrlContext($config);

        $formats = array_column((array) $config->get('output.formats'), 'name');
        self::assertNotEmpty($formats);
        foreach ($formats as $format) {
            $expected = array_map(
                fn ($value): string => \is_string($value) ? $value : '',
                $config->getOutputFormatProperties($format, ['subpath', 'filename', 'extension'])
            );
            self::assertSame($expected, $context->getOutputFormatStrings($format), $format);
        }
        self::assertSame(['subpath' => '', 'filename' => 'index', 'extension' => 'html'], $context->getOutputFormatStrings('html'));
        self::assertSame(['subpath' => '', 'filename' => '', 'extension' => ''], $context->getOutputFormatStrings('unknown'));
    }

    public function testValuesAreReadOnce(): void
    {
        $config = new Config(['baseurl' => 'https://example.com/']);
        $context = new UrlContext($config);
        self::assertSame('https://example.com', $context->getBaseurl());

        // a context is used for one build: a change of the configuration is seen by a new context only
        $config->import(['baseurl' => 'https://example.org/'], Config::IMPORT_MERGE);
        self::assertSame('https://example.com', $context->getBaseurl());
        self::assertSame('https://example.org', (new UrlContext($config))->getBaseurl());
    }
}
