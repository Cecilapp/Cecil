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

namespace Cecil\Test\Unit\Renderer;

use Cecil\Builder;
use Cecil\Collection\Page\Collection as PagesCollection;
use Cecil\Collection\Page\Page;
use Cecil\Config;
use Cecil\Renderer\Site;
use PHPUnit\Framework\TestCase;

class SiteTest extends TestCase
{
    public function testPagesAreFilteredByLanguageAndMemoized(): void
    {
        $builder = $this->createBuilder();
        $site = new Site($builder, 'fr');

        $pages = $site->getPages();
        self::assertSame(['fr-page'], $this->ids($pages));
        self::assertSame(['fr-page'], $this->ids($site['pages']));
        // same pages objects
        self::assertSame($pages->get('fr-page'), $site->getPages()->get('fr-page'));
    }

    public function testChangesToReturnedPagesDoNotAlterNextAccesses(): void
    {
        $site = new Site($this->createBuilder(), 'fr');

        $site->getPages()->remove('fr-page');

        self::assertSame(['fr-page'], $this->ids($site->getPages()));
    }

    public function testPagesAreRefreshedWhenBuilderPagesChange(): void
    {
        $builder = $this->createBuilder();
        $site = new Site($builder, 'fr');
        $site->getPages(); // memoized

        // a page added to the builder's collection
        $builder->getPages()->add((new Page('fr-page-2'))->setVariable('language', 'fr'));
        self::assertSame(['fr-page', 'fr-page-2'], $this->ids($site->getPages()));

        // the builder's collection replaced by a collection of the same size
        $builder->setPages(new PagesCollection('all-pages', [
            (new Page('en-page-1'))->setVariable('language', 'en'),
            (new Page('en-page-2'))->setVariable('language', 'en'),
            (new Page('fr-page-3'))->setVariable('language', 'fr'),
        ]));
        self::assertSame(['fr-page-3'], $this->ids($site->getPages()));

        // a page replaced by another object
        $builder->getPages()->replace('fr-page-3', (new Page('fr-page-3'))->setVariable('language', 'fr')->setVariable('title', 'New'));
        self::assertSame('New', $site->getPages()->get('fr-page-3')->getVariable('title'));

        // a page removed
        $builder->getPages()->remove('fr-page-3');
        self::assertSame([], $this->ids($site->getPages()));
    }

    public function testPagesAreKeptWhenTheSamePageIsPutBack(): void
    {
        $builder = $this->createBuilder();
        $site = new Site($builder, 'fr');
        $page = $site->getPages()->get('fr-page');

        // what the Render step does for each page
        $builder->getPages()->replace('fr-page', $builder->getPages()->get('fr-page'));

        self::assertSame($page, $site->getPages()->get('fr-page'));
        self::assertSame(['fr-page'], $this->ids($site->getPages()));
    }

    /**
     * @return list<string>
     */
    private function ids(PagesCollection $pages): array
    {
        return array_values(array_map(fn (Page $page) => $page->getId(), $pages->toArray()));
    }

    private function createBuilder(): Builder
    {
        $builder = Builder::create(new Config([
            'language'  => 'en',
            'languages' => [
                ['code' => 'en', 'locale' => 'en_US'],
                ['code' => 'fr', 'locale' => 'fr_FR'],
            ],
        ]));
        $builder->setPages(new PagesCollection('all-pages', [
            (new Page('en-page'))->setVariable('language', 'en'),
            (new Page('fr-page'))->setVariable('language', 'fr'),
        ]));

        return $builder;
    }
}
