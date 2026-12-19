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

namespace Cecil\Test\Unit\Renderer\Extension;

use Cecil\Builder;
use Cecil\Collection\Page\Collection as PagesCollection;
use Cecil\Collection\Page\Page;
use Cecil\Collection\Page\Type;
use Cecil\Renderer\Extension\Collection;
use PHPUnit\Framework\TestCase;

class CollectionTest extends TestCase
{
    public function testFilterByGivesTheSameResultsWithAndWithoutIndex(): void
    {
        $pages = $this->createPages();
        $extension = new Collection(new Builder());
        $values = ['', 'a', 'b', 'c', 'blog', 'blog/post', 'docs', '1', '01', '1e0', 'missing', 'Array'];

        foreach (['layout', 'folder', 'section'] as $variable) {
            // first call is a full scan, next ones use the index
            for ($i = 0; $i < 3; $i++) {
                foreach ($values as $value) {
                    self::assertSame(
                        $this->ids($this->referenceFilterBy($pages, $variable, $value)),
                        $this->ids($extension->filterBy($pages, $variable, $value)),
                        \sprintf('filter_by("%s", "%s"), call #%d', $variable, $value, $i + 1)
                    );
                }
            }
        }
    }

    public function testFilterByIndexIsRebuiltWhenTheCollectionChanges(): void
    {
        $pages = $this->createPages();
        $extension = new Collection(new Builder());
        $extension->filterBy($pages, 'layout', 'a');
        // `true` loosely matches any non-empty string
        self::assertSame(['a1', 'a2', 'true'], $this->ids($extension->filterBy($pages, 'layout', 'a')));

        $pages->add((new Page('new'))->setVariable('layout', 'a'));

        self::assertSame(['a1', 'a2', 'true', 'new'], $this->ids($extension->filterBy($pages, 'layout', 'a')));
    }

    public function testFilterByIndexIsRebuiltAfterSameSizeChanges(): void
    {
        $pages = $this->createPages();
        $extension = new Collection(new Builder());
        $extension->filterBy($pages, 'layout', 'a');
        $extension->filterBy($pages, 'layout', 'a');

        // replacement
        $pages->replace('b1', (new Page('c1'))->setVariable('layout', 'a'));
        self::assertSame(['a1', 'c1', 'a2', 'true'], $this->ids($extension->filterBy($pages, 'layout', 'a')));

        // removal then addition
        $pages->remove('a2');
        $pages->add((new Page('d1'))->setVariable('layout', 'a'));
        self::assertSame(['a1', 'c1', 'true', 'd1'], $this->ids($extension->filterBy($pages, 'layout', 'a')));
    }

    public function testFilterByIndexIsSharedByClonesAndKeptWhenUsed(): void
    {
        $pages = $this->createPages();
        $extension = new Collection(new Builder());
        $extension->filterBy($pages, 'layout', 'a');

        for ($i = 0; $i < 20; $i++) {
            // a clone of the same content, and other collections, filtered between two uses
            self::assertSame(['a1', 'a2', 'true'], $this->ids($extension->filterBy(clone $pages, 'layout', 'a')));
            $extension->filterBy($this->createPages(), 'layout', 'b');
        }
        $index = (new \ReflectionProperty(Collection::class, 'filterByIndex'))->getValue($extension);
        self::assertIsArray($index[$pages->getVersion()]['layout']);
        self::assertLessThanOrEqual(8, \count($index));
    }

    public function testFilterByDoesNotIndexOtherVariables(): void
    {
        $extension = new Collection(new Builder());
        $pages = $this->createPages();
        $extension->filterBy($pages, 'custom', 'x');
        $extension->filterBy($pages, 'custom', 'x');

        // a custom variable changed after the first calls, without changing the collection
        $pages->get('a1')->setVariable('custom', 'x');
        self::assertSame(['a1'], $this->ids($extension->filterBy($pages, 'custom', 'x')));
        $index = (new \ReflectionProperty(Collection::class, 'filterByIndex'))->getValue($extension);
        self::assertArrayNotHasKey($pages->getVersion(), $index);
    }

    public function testFilterByKeepsItemsKeysAndOrder(): void
    {
        $pages = $this->createPages()->reverse();
        $extension = new Collection(new Builder());
        $expected = $this->referenceFilterBy($pages, 'layout', 'a')->toArray();
        $extension->filterBy($pages, 'layout', 'a');

        self::assertSame($expected, $extension->filterBy($pages, 'layout', 'a')->toArray());
    }

    private function createPages(): PagesCollection
    {
        return new PagesCollection('pages', [
            (new Page('a1'))->setVariable('layout', 'a'),
            (new Page('b1'))->setVariable('layout', 'b'),
            (new Page('a2'))->setVariable('layout', 'a'),
            (new Page('redirect'))->setVariable('layout', 'a')->setVariable('redirect', 'a1'),
            (new Page('home'))->setVariable('layout', 'a')->setType(Type::HOMEPAGE->value),
            (new Page('null'))->setVariable('layout', null),
            (new Page('empty'))->setVariable('layout', ''),
            (new Page('int'))->setVariable('layout', 1),
            (new Page('float'))->setVariable('layout', 1.0),
            (new Page('true'))->setVariable('layout', true),
            (new Page('array'))->setVariable('layout', ['a']),
            (new Page('numeric-string'))->setVariable('layout', '1'),
            (new Page('blog/post'))->setPath('blog/post'),
            (new Page('blog/post/item'))->setPath('blog/post/item'),
            (new Page('docs'))->setPath('docs/intro')->setVariable('section', 'docs'),
        ]);
    }

    /**
     * Previous implementation of filterBy(), without index.
     */
    private function referenceFilterBy(PagesCollection $pages, string $variable, string $value): PagesCollection
    {
        return $pages->filter(function (Page $page) use ($variable, $value): bool {
            $method = 'get' . ucfirst($variable);
            if (method_exists($page, $method) && $page->$method() == $value) {
                return $page->getType() == Type::PAGE->value && $page->getVariable('redirect') === null;
            }
            if ($page->getVariable($variable) == $value) {
                return $page->getType() == Type::PAGE->value && $page->getVariable('redirect') === null;
            }

            return false;
        });
    }

    /**
     * @return list<string>
     */
    private function ids(\Cecil\Collection\CollectionInterface $pages): array
    {
        return array_values(array_map(fn (Page $page) => $page->getId(), $pages->toArray()));
    }
}
