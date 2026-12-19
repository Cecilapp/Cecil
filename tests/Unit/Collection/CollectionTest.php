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

namespace Cecil\Test\Unit\Collection;

use Cecil\Collection\Collection;
use Cecil\Collection\Item;
use PHPUnit\Framework\TestCase;

class CollectionTest extends TestCase
{
    public function testCollectionLookupsStayInSyncAfterMutations(): void
    {
        $collection = new Collection('test');
        $first = new Item('first');
        $second = new Item('second');

        $collection->add($first);
        $collection->add($second);

        self::assertTrue($collection->has('first'));
        self::assertSame(0, $collection->getPosition('first'));
        self::assertSame($second, $collection->get('second'));

        $replacement = new Item('replacement');
        $collection->replace('first', $replacement);

        self::assertFalse($collection->has('first'));
        self::assertTrue($collection->has('replacement'));
        self::assertSame(0, $collection->getPosition('replacement'));
        self::assertSame($replacement, $collection->get('replacement'));

        $collection->remove('second');

        self::assertFalse($collection->has('second'));
        self::assertCount(1, $collection);
    }

    public function testDerivedCollectionsRebuildLookupIndex(): void
    {
        $collection = new Collection('test', [
            new Item('b'),
            new Item('a'),
        ]);

        $sorted = $collection->usort(function (Item $left, Item $right): int {
            return $left->getId() <=> $right->getId();
        });
        $filtered = $sorted->filter(function (Item $item): bool {
            return $item->getId() === 'b';
        });

        self::assertSame(0, $sorted->getPosition('a'));
        self::assertSame(1, $sorted->getPosition('b'));
        self::assertTrue($filtered->has('b'));
        self::assertSame(1, $filtered->getPosition('b'));
    }

    public function testUsortDoesNotAlterTheCollection(): void
    {
        $collection = new Collection('test', [new Item('b'), new Item('a')]);

        $sorted = $collection->usort(function (Item $left, Item $right): int {
            return $left->getId() <=> $right->getId();
        });

        self::assertSame('a', $sorted->first()?->getId());
        self::assertSame('b', $collection->first()?->getId());
        self::assertSame(0, $collection->getPosition('b'));
    }

    public function testUsortWithoutCallbackDoesNotAlterTheCollection(): void
    {
        $b = new Item('b');
        $a = new Item('a');
        $collection = new Collection('test', [$b, $a]);
        // items are compared by value: makes "b" greater than "a"
        $b['weight'] = 2;
        $a['weight'] = 1;

        $sorted = $collection->usort();

        self::assertSame(['a', 'b'], array_map(fn (Item $item) => $item->getId(), $sorted->toArray()));
        self::assertSame(['b', 'a'], array_map(fn (Item $item) => $item->getId(), $collection->toArray()));
    }

    public function testAddDuplicateItemThrowsDomainException(): void
    {
        $collection = new Collection('test');
        $item = new Item('duplicate');
        $collection->add($item);

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('item already exists');

        $collection->add(new Item('duplicate'));
    }

    public function testGetReplaceAndRemoveMissingItemThrowDomainException(): void
    {
        $collection = new Collection('test');

        try {
            $collection->get('missing');
            self::fail('Expected exception was not thrown.');
        } catch (\DomainException $e) {
            self::assertStringContainsString('Failed getting "missing"', $e->getMessage());
        }

        try {
            $collection->replace('missing', new Item('other'));
            self::fail('Expected exception was not thrown.');
        } catch (\DomainException $e) {
            self::assertStringContainsString('Failed replacing "missing"', $e->getMessage());
        }

        try {
            $collection->remove('missing');
            self::fail('Expected exception was not thrown.');
        } catch (\DomainException $e) {
            self::assertStringContainsString('Failed removing "missing"', $e->getMessage());
        }
    }

    public function testFirstAndLastReturnNullOnEmptyCollection(): void
    {
        $collection = new Collection('empty');

        self::assertNull($collection->first());
        self::assertNull($collection->last());
    }

    public function testArrayAccessAndHelpersBehaveAsExpected(): void
    {
        $collection = new Collection('helpers');
        $first = new Item('first');
        $second = new Item('second');

        $collection[] = $first;
        $collection[] = $second;

        self::assertTrue(isset($collection['first']));
        self::assertSame($first, $collection['first']);
        self::assertSame([0, 1], $collection->keys());
        self::assertSame('helpers', (string) $collection);
        self::assertStringEndsWith("\n", $collection->toJson());

        unset($collection['first']);
        self::assertFalse($collection->has('first'));
    }

    public function testReverseAndMapReturnDerivedCollections(): void
    {
        $collection = new Collection('test', [
            new Item('a'),
            new Item('b'),
        ]);

        $reversed = $collection->reverse();
        $mapped = $collection->map(function (Item $item): Item {
            return new Item($item->getId() . '-mapped');
        });

        self::assertSame('b', $reversed->first()?->getId());
        self::assertSame('a-mapped', $mapped->first()?->getId());
    }

    public function testLookupsUseIndexAfterManyAdditions(): void
    {
        $collection = new Collection('test');
        for ($i = 0; $i < 1000; $i++) {
            $collection->add(new Item("item-$i"));
        }

        self::assertTrue($collection->has('item-999'));
        self::assertSame(500, $collection->getPosition('item-500'));
        self::assertFalse($collection->has('item-1000'));

        $collection->remove('item-500');
        self::assertFalse($collection->has('item-500'));
        self::assertSame(501, $collection->getPosition('item-501'));

        $collection->add(new Item('item-1000'));
        self::assertSame(1000, $collection->getPosition('item-1000'));
    }

    public function testLookupsStayValidWhenAnItemIdentifierChanges(): void
    {
        $item = new Item('before');
        $collection = new Collection('test', [new Item('first'), $item]);

        self::assertTrue($collection->has('before'));

        $item->setId('after');

        // the new identifier first
        self::assertTrue($collection->has('after'));
        self::assertSame($item, $collection->get('after'));
        self::assertFalse($collection->has('before'));
        self::assertSame(1, $collection->getPosition('after'));

        $this->expectException(\DomainException::class);
        $collection->add(new Item('after'));
    }

    public function testRemovingADuplicatedIdentifierKeepsTheOtherItem(): void
    {
        $remaining = new Item('b');
        $collection = new Collection('test', [new Item('a'), $remaining]);
        self::assertTrue($collection->has('a'));

        $collection->replace('a', new Item('b'));
        $collection->remove('b');

        self::assertTrue($collection->has('b'));
        self::assertSame($remaining, $collection->get('b'));
    }

    public function testVersionChangesWithContentAndIsKeptByClones(): void
    {
        $collection = new Collection('test', [new Item('a')]);
        $version = $collection->getVersion();
        $clone = clone $collection;

        self::assertSame($version, $clone->getVersion());
        self::assertNotSame($version, (new Collection('test', [new Item('a')]))->getVersion());

        $collection->add(new Item('b'));
        self::assertNotSame($version, $versionAdded = $collection->getVersion());
        $collection->replace('b', new Item('c'));
        self::assertNotSame($versionAdded, $versionReplaced = $collection->getVersion());
        $collection->remove('c');
        self::assertNotSame($versionReplaced, $collection->getVersion());

        // the clone is not changed
        self::assertSame($version, $clone->getVersion());
        self::assertFalse($clone->has('b'));
    }

    public function testReplacingWithTheSameItemKeepsTheVersion(): void
    {
        $item = new Item('a');
        $collection = new Collection('test', [$item]);
        $version = $collection->getVersion();

        $collection->replace('a', $item);
        self::assertSame($version, $collection->getVersion());
        self::assertSame($item, $collection->get('a'));

        $collection->replace('a', new Item('a'));
        self::assertNotSame($version, $collection->getVersion());
    }

    public function testNumericIdentifiers(): void
    {
        $collection = new Collection('test', [new Item('404'), new Item('0404')]);

        self::assertSame(0, $collection->getPosition('404'));
        self::assertSame(1, $collection->getPosition('0404'));
    }
}
