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

namespace Cecil\Doctor;

use Cecil\Builder;
use Cecil\Collection\Page\Page;
use Cecil\Collection\Page\Schema;
use Cecil\Converter\ConverterInterface;
use Cecil\Exception\FrontmatterException;
use Cecil\Exception\RuntimeException;
use Cecil\Step\Pages\Load as PagesLoadStep;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

/**
 * Front matter diagnosis domain service.
 *
 * Checks the syntax of the front matter of each page, then (unless `pages.validation` is `false`)
 * its variables against the built-in schema and the user schemas (`pages.schema`), as the build does.
 */
class FrontmatterDoctor
{
    private const int MAX_ERRORS_PER_FILE = 20;

    /**
     * @param array{page?: string} $options
     *
     * @return array{
     *   summary: array{files_scanned: int, files_with_frontmatter: int, valid_frontmatters: int, invalid_frontmatters: int, files_without_frontmatter: int, invalid_schemas: int},
     *   findings: array<int, array{file: string, file_absolute: string, line: int|null, status: string, details: string}>
     * }
     */
    public function diagnose(Builder $builder, array $options = []): array
    {
        $page = (string) ($options['page'] ?? '');
        $step = new PagesLoadStep($builder);
        $step->init(['page' => $page]);
        if ($step->canProcess()) {
            $step->process();
        }

        $files = $builder->getPagesFiles();
        if (!$files instanceof Finder) {
            return [
                'summary' => [
                    'files_scanned' => 0,
                    'files_with_frontmatter' => 0,
                    'valid_frontmatters' => 0,
                    'invalid_frontmatters' => 0,
                    'files_without_frontmatter' => 0,
                    'invalid_schemas' => 0,
                ],
                'findings' => [],
            ];
        }

        $format = (string) $builder->getConfig()->get('pages.frontmatter');
        $converter = $builder->getConverter();
        // same schemas as the build (see `Cecil\Step\Pages\Convert::validateFrontmatter()`)
        $schema = $builder->getConfig()->get('pages.validation') === false
            ? null
            : new Schema((array) $builder->getConfig()->get('pages.schema'));

        $filesScanned = 0;
        $filesWithFrontmatter = 0;
        $validFrontmatters = 0;
        $invalidFrontmatters = 0;
        $filesWithoutFrontmatter = 0;
        $invalidSchemas = 0;
        $findings = [];

        /** @var SplFileInfo $file */
        foreach ($files as $file) {
            $filesScanned++;
            $fileRelativePath = $file->getRelativePathname();
            $fileAbsolutePath = $file->getRealPath() ?: $file->getPathname();

            try {
                $parsedPage = (new Page($file))->parse();
            } catch (RuntimeException $e) {
                $invalidFrontmatters++;
                $findings[] = [
                    'file' => $fileRelativePath,
                    'file_absolute' => $fileAbsolutePath,
                    'line' => $e->getLine() > 0 ? $e->getLine() : null,
                    'status' => 'error',
                    'details' => $e->getMessage(),
                ];

                continue;
            }

            $frontmatter = $parsedPage->getFrontmatter();
            if ($frontmatter === null || trim($frontmatter) === '') {
                $filesWithoutFrontmatter++;

                continue;
            }

            $filesWithFrontmatter++;

            $fileErrors = $this->collectFrontmatterErrors($converter, $frontmatter, $format);
            if (empty($fileErrors)) {
                $schemaError = $schema !== null ? $this->collectSchemaError($schema, $converter, $parsedPage, $frontmatter, $format) : null;
                if ($schemaError === null) {
                    $validFrontmatters++;

                    continue;
                }

                $invalidFrontmatters++;
                $invalidSchemas++;
                $findings[] = [
                    'file' => $fileRelativePath,
                    'file_absolute' => $fileAbsolutePath,
                    'line' => null,
                    'status' => 'error',
                    'details' => $schemaError,
                ];

                continue;
            }

            $invalidFrontmatters += \count($fileErrors);
            foreach ($fileErrors as $error) {
                $findings[] = [
                    'file' => $fileRelativePath,
                    'file_absolute' => $fileAbsolutePath,
                    'line' => $error['line'],
                    'status' => 'error',
                    'details' => $error['details'],
                ];
            }
        }

        return [
            'summary' => [
                'files_scanned' => $filesScanned,
                'files_with_frontmatter' => $filesWithFrontmatter,
                'valid_frontmatters' => $validFrontmatters,
                'invalid_frontmatters' => $invalidFrontmatters,
                'files_without_frontmatter' => $filesWithoutFrontmatter,
                'invalid_schemas' => $invalidSchemas,
            ],
            'findings' => $findings,
        ];
    }

    /**
     * Validates the variables of a front matter against the schemas, with the section and the key of the page
     * computed as in the build (the page is created from its file, as by the `Create` step).
     *
     * Returns the message(s) of the validation (one per line), or `null` if the variables are valid.
     */
    private function collectSchemaError(Schema $schema, ConverterInterface $converter, Page $page, string $frontmatter, string $format): ?string
    {
        try {
            $schema->validate($converter->convertFrontmatter($frontmatter, $format), $page->getSection(), Schema::pageKey($page));
        } catch (FrontmatterException $e) {
            return $e->getMessage();
        }

        return null;
    }

    /**
     * @return array<int, array{line: int|null, details: string}>
     */
    private function collectFrontmatterErrors(ConverterInterface $converter, string $frontmatter, string $format): array
    {
        if ($format !== 'yaml') {
            try {
                $converter->convertFrontmatter($frontmatter, $format);

                return [];
            } catch (RuntimeException $e) {
                return [[
                    'line' => $e->getLine() > 0 ? $e->getLine() : null,
                    'details' => $e->getMessage(),
                ]];
            }
        }

        // For YAML, retry parsing while removing the failing line to expose additional errors.
        $workingLines = preg_split('/\r\n|\r|\n/', $frontmatter) ?: [];
        $lineMap = [];
        $lineCount = \count($workingLines);
        for ($line = 1; $line <= $lineCount; $line++) {
            $lineMap[] = $line;
        }

        $errors = [];
        $seen = [];
        $attempts = 0;

        while (!empty($workingLines) && $attempts < self::MAX_ERRORS_PER_FILE) {
            $attempts++;

            try {
                $converter->convertFrontmatter(implode("\n", $workingLines), $format);

                break;
            } catch (RuntimeException $e) {
                $reportedLine = $e->getLine() > 0 ? $e->getLine() : null;
                $originalLine = null;
                if ($reportedLine !== null && isset($lineMap[$reportedLine - 1])) {
                    $originalLine = $lineMap[$reportedLine - 1];
                }

                $fingerprint = \sprintf('%s|%s', $e->getMessage(), (string) ($originalLine ?? 0));
                if (!isset($seen[$fingerprint])) {
                    $seen[$fingerprint] = true;
                    $errors[] = [
                        'line' => $originalLine,
                        'details' => $e->getMessage(),
                    ];
                }

                if ($reportedLine === null || !isset($lineMap[$reportedLine - 1])) {
                    break;
                }

                unset($workingLines[$reportedLine - 1], $lineMap[$reportedLine - 1]);
                $workingLines = array_values($workingLines);
                $lineMap = array_values($lineMap);
            }
        }

        return $errors;
    }
}
