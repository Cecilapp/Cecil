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

namespace Cecil\Collection\Page;

use Cecil\Exception\RuntimeException;
use Symfony\Component\Finder\SplFileInfo;

/**
 * Parser class.
 *
 * Parses the front matter and body of a file, extracting metadata and content.
 */
class Parser
{
    // Delimiters must be on their own line to avoid matching values containing ---/+++/-->
    // https://regex101.com/r/4TewvO/1
    public const string PATTERN = '(?m)^\s*(?:<!--|---|\+\+\+)\h*\R(.*?)^\h*(?:-->|---|\+\+\+)\h*\R?(.*)$';

    /** @var SplFileInfo */
    protected $file;

    /** @var string */
    protected $frontmatter;

    /** @var string */
    protected $body;

    public function __construct(SplFileInfo $file)
    {
        $this->file = $file;
    }

    /**
     * Parse the contents of the file.
     *
     * Example:
     * ---
     * title: Title
     * date: 2016-07-29
     * ---
     * Lorem Ipsum.
     *
     * @throws RuntimeException
     */
    public function parse(): self
    {
        if ($this->file->isFile()) {
            if (!$this->file->isReadable()) {
                throw new RuntimeException('Cannot read file.');
            }
            $content = $this->file->getContents();
            // remove the UTF-8 byte order mark, otherwise the front matter is not detected
            if (str_starts_with($content, "\xEF\xBB\xBF")) {
                $content = substr($content, 3);
            }
            preg_match(
                '/' . self::PATTERN . '/s',
                $content,
                $matches
            );
            // if there is not front matter, set body only
            if (empty($matches)) {
                $this->body = $content;

                return $this;
            }
            $this->frontmatter = trim($matches[1]);
            $this->body = trim($matches[2]);
        }

        return $this;
    }

    /**
     * Get front matter.
     */
    public function getFrontmatter(): ?string
    {
        return $this->frontmatter;
    }

    /**
     * Get body.
     */
    public function getBody(): string
    {
        return $this->body;
    }
}
