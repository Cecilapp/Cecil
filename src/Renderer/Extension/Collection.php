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

namespace Cecil\Renderer\Extension;

use Cecil\Builder;
use Cecil\Collection\CollectionInterface;
use Cecil\Collection\Page\Collection as PagesCollection;
use Cecil\Collection\Page\Page;
use Cecil\Collection\Page\Type;
use Twig\Extension\AbstractExtension;

/**
 * Collection Twig extension.
 *
 * Provides filters for filtering and sorting page collections in Twig templates.
 */
class Collection extends AbstractExtension
{
    /** @var Builder */
    protected $builder;

    /**
     * Maximum number of collections versions for which filterBy() keeps indexes.
     */
    private const FILTER_BY_INDEX_VERSIONS = 8;

    /**
     * Variables indexed by filterBy(): their values are not expected to change during rendering.
     * Other variables (e.g.: custom front matter) may be changed by a template, a plugin or a subscriber.
     */
    private const FILTER_BY_INDEXED_VARIABLES = ['layout', 'folder', 'section', 'type', 'language'];

    /**
     * Indexes used by filterBy(), per version of collection and per variable
     * (`null` when the collection has been filtered only once by the variable).
     *
     * @var array<int, array<string, array<string, mixed>|null>>
     */
    private array $filterByIndex = [];

    public function __construct(Builder $builder)
    {
        $this->builder = $builder;
    }

    #[\Override]
    public function getFilters(): array
    {
        return [
            new \Twig\TwigFilter('sort_by_title', [$this, 'sortByTitle']),
            new \Twig\TwigFilter('sort_by_date', [$this, 'sortByDate']),
            new \Twig\TwigFilter('sort_by_weight', [$this, 'sortByWeight']),
            new \Twig\TwigFilter('filter_by', [$this, 'filterBy']),
        ];
    }

    /**
     * Filters by Section.
     */
    public function filterBySection(PagesCollection $pages, string $section): CollectionInterface
    {
        return $this->filterBy($pages, 'section', $section);
    }

    /**
     * Filters a pages collection by variable's name/value.
     */
    public function filterBy(PagesCollection $pages, string $variable, string $value): CollectionInterface
    {
        $filter = function (Page $page) use ($variable, $value): bool {
            // is a dedicated getter exists?
            $method = 'get' . ucfirst($variable);
            if (method_exists($page, $method) && $page->$method() == $value) {
                return $page->getType() == Type::PAGE->value && $page->getVariable('redirect') === null;
            }
            // or a classic variable
            if ($page->getVariable($variable) == $value) {
                return $page->getType() == Type::PAGE->value && $page->getVariable('redirect') === null;
            }

            return false;
        };

        // full scan for a variable that may change after the index is built,
        // and for a numeric value, that may loosely match different strings (e.g.: "1e1" == "10")
        if (!\in_array($variable, self::FILTER_BY_INDEXED_VARIABLES, true) || is_numeric($value)) {
            return $pages->filter($filter);
        }

        // the same collection (e.g.: `site.pages`) is often filtered many times by the same variable:
        // from the second time, index pages by values of the variable.
        // Indexes are stored by version of the collection's content, which is kept by clones.
        $version = $pages->getVersion();
        // the most recently used version is moved last, and the least recently used one is forgotten
        $indexes = $this->filterByIndex[$version] ?? [];
        unset($this->filterByIndex[$version]);
        if (\count($this->filterByIndex) >= self::FILTER_BY_INDEX_VERSIONS) {
            unset($this->filterByIndex[array_key_first($this->filterByIndex)]);
        }
        if (!\array_key_exists($variable, $indexes)) {
            $indexes[$variable] = null;
            $this->filterByIndex[$version] = $indexes;

            return $pages->filter($filter);
        }
        $index = $indexes[$variable] ??= $this->buildFilterByIndex($pages, $variable);
        $this->filterByIndex[$version] = $indexes;

        // candidates are pages with this value, and pages with a value that may loosely match it;
        // all of them are checked with the filter to keep the exact same behavior
        $items = $pages->toArray();
        $ranks = array_merge($index['values'][$value] ?? [], $index['others']);
        sort($ranks);
        $filtered = [];
        foreach ($ranks as $rank) {
            $key = $index['keys'][$rank];
            if (isset($items[$key]) && $filter($items[$key])) {
                $filtered[$key] = $items[$key];
            }
        }

        return new PagesCollection($pages->getId(), $filtered);
    }

    /**
     * Builds the index of pages ranks (in the collection order) by the (string) values of a variable.
     *
     * @return array{keys: array<int, int>, values: array<string, array<int, int>>, others: array<int, int>}
     */
    private function buildFilterByIndex(PagesCollection $pages, string $variable): array
    {
        $items = $pages->toArray();
        $index = ['keys' => array_keys($items), 'values' => [], 'others' => []];
        $method = 'get' . ucfirst($variable);
        foreach (array_values($items) as $position => $page) {
            $values = [$page->getVariable($variable)];
            if (method_exists($page, $method)) {
                $values[] = $page->$method();
            }
            foreach ($values as $pageValue) {
                // the filtered value is a non-numeric string: with loose comparison,
                // null and false can only match "", integers are compared as strings, arrays never match,
                // others (true, floats, objects) are always candidates
                $key = match (true) {
                    \is_string($pageValue) => $pageValue,
                    $pageValue === null, $pageValue === false => '',
                    \is_int($pageValue) => (string) $pageValue,
                    \is_array($pageValue) => null,
                    default => false,
                };
                if (\is_string($key)) {
                    $index['values'][$key][$position] = $position;
                } elseif ($key === false) {
                    $index['others'][$position] = $position;
                }
            }
        }
        // a page could be referenced twice (getter and variable)
        foreach ($index['values'] as $key => $positions) {
            $index['values'][$key] = array_values($positions);
        }
        $index['others'] = array_values($index['others']);

        return $index;
    }

    /**
     * Sorts a collection by title.
     *
     * @param \Traversable<string, mixed> $collection
     *
     * @return array<string, mixed>
     */
    public function sortByTitle(\Traversable $collection): array
    {
        $callback = function ($a, $b) {
            return strnatcasecmp((string) ($a['title'] ?? ''), (string) ($b['title'] ?? ''));
        };

        $collection = iterator_to_array($collection);
        uasort($collection, $callback);

        return $collection;
    }

    /**
     * Sorts a collection by weight.
     *
     * @param \Traversable<mixed>|array<mixed> $collection
     *
     * @return list<mixed>
     */
    public function sortByWeight($collection): array
    {
        $callback = function ($a, $b) {
            if (!isset($a['weight'])) {
                $a['weight'] = 0;
            }
            if (!isset($b['weight'])) {
                $b['weight'] = 0;
            }
            if ($a['weight'] == $b['weight']) {
                return 0;
            }

            return $a['weight'] < $b['weight'] ? -1 : 1;
        };

        if (!\is_array($collection)) {
            $collection = iterator_to_array($collection);
        }
        usort($collection, $callback);

        return $collection;
    }

    /**
     * Sorts by creation date (or 'updated' date): the most recent first.
     *
     * @param \Traversable<mixed> $collection
     *
     * @return list<mixed>
     */
    public function sortByDate(\Traversable $collection, string $variable = 'date', bool $descTitle = false): array
    {
        $callback = function ($a, $b) use ($variable, $descTitle) {
            if ($a[$variable] == $b[$variable]) {
                // if dates are equal and "descTitle" is true
                if ($descTitle && (isset($a['title']) && isset($b['title']))) {
                    return strnatcmp($b['title'], $a['title']);
                }

                return 0;
            }

            return $a[$variable] > $b[$variable] ? -1 : 1;
        };

        $collection = iterator_to_array($collection);
        usort($collection, $callback);

        return $collection;
    }
}
