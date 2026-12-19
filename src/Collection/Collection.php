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

namespace Cecil\Collection;

/**
 * Class Collection.
 *
 * Represents a collection of items, providing methods to manage them.
 *
 * @template T of ItemInterface
 */
class Collection implements CollectionInterface
{
    /**
     * Collection's identifier.
     * @var string
     */
    protected $id;
    /**
     * Collection's items.
     * @var array<int, T>
     */
    protected $items = [];
    /**
     * Index of items positions by their identifier, built on demand.
     * @var array<string, int>|null
     */
    private ?array $positions = null;
    /**
     * Number of items identifiers changed when the index was built.
     */
    private int $positionsIdChanges = 0;
    /**
     * Whether several items share an identifier, when the index was built.
     */
    private bool $duplicates = false;
    /**
     * Version of the collection's content.
     */
    private int $version;
    /**
     * Last version given to a collection.
     */
    private static int $versions = 0;

    /**
     * @param array<int, T> $items
     */
    public function __construct(string $id, array $items = [])
    {
        $this->setId($id);
        $this->items = $items;
        $this->version = ++self::$versions;
    }

    /**
     * Returns the version of the collection's content: it changes when items are added, replaced or removed,
     * and is kept by a clone (until it is changed).
     */
    public function getVersion(): int
    {
        return $this->version;
    }

    /**
     * {@inheritdoc}
     */
    public function setId(string $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * Search an item by ID.
     *
     * @return array<int, T>
     */
    protected function searchItem(string $id): array
    {
        $position = $this->findPosition($id);
        if ($position === null) {
            return [];
        }

        return [$position => $this->items[$position]];
    }

    /**
     * Returns the position of an item from its identifier, or null if it does not exist.
     *
     * Uses an index (built on demand) instead of a full scan of the items.
     */
    private function findPosition(string $id): ?int
    {
        $position = $this->getPositions()[$id] ?? null;
        // the index is stale (e.g.: an item identifier has been changed): rebuild it
        if ($position !== null && (!isset($this->items[$position]) || $this->items[$position]->getId() !== $id)) {
            $this->positions = null;
            $position = $this->getPositions()[$id] ?? null;
        }

        return $position;
    }

    /**
     * Returns the index of items positions by their identifier.
     *
     * @return array<string, int>
     */
    private function getPositions(): array
    {
        // (re)builds the index if an item identifier has been changed since
        if ($this->positions === null || $this->positionsIdChanges !== Item::getIdChanges()) {
            $this->positions = [];
            $this->positionsIdChanges = Item::getIdChanges();
            $this->duplicates = false;
            foreach ($this->items as $position => $item) {
                if (isset($this->positions[$item->getId()])) {
                    $this->duplicates = true;
                    continue;
                }
                $this->positions[$item->getId()] = $position;
            }
        }

        return $this->positions;
    }

    /**
     * {@inheritdoc}
     *
     * @throws \DomainException
     */
    public function getPosition(string $id): int
    {
        $result = $this->searchItem($id);
        $position = key($result);
        if (!\is_int($position)) {
            throw new \DomainException(\sprintf('"%s" does not exist in "%s" collection.', $id, $this->getId()));
        }

        return $position;
    }

    /**
     * {@inheritdoc}
     */
    public function has(string $id): bool
    {
        return !empty($this->searchItem($id));
    }

    /**
     * {@inheritdoc}
     *
     * @param T $item
     *
     * @throws \DomainException
     */
    public function add(ItemInterface $item): CollectionInterface
    {
        if ($this->has($item->getId())) {
            throw new \DomainException(\sprintf('Failed adding "%s" in "%s" collection: item already exists.', $item->getId(), $this->getId()));
        }
        $this->items[] = $item;
        $this->version = ++self::$versions;
        if ($this->positions !== null) {
            $this->positions[$item->getId()] = (int) array_key_last($this->items);
        }

        return $this;
    }

    /**
     * {@inheritdoc}
     *
     * @param T $item
     *
     * @throws \DomainException
     */
    public function replace(string $id, ItemInterface $item): CollectionInterface
    {
        try {
            $position = $this->getPosition($id);
            // putting back the same object does not change the collection
            if ($this->items[$position] !== $item) {
                $this->items[$position] = $item;
                $this->version = ++self::$versions;
            }
            if ($item->getId() !== $id) {
                $this->positions = null;
            }
        } catch (\DomainException) {
            throw new \DomainException(\sprintf('Failed replacing "%s" in "%s" collection: item does not exist.', $id, $this->getId()));
        }

        return $this;
    }

    /**
     * {@inheritdoc}
     *
     * @throws \DomainException
     */
    public function remove(string $id): CollectionInterface
    {
        try {
            unset($this->items[$this->getPosition($id)]);
            $this->version = ++self::$versions;
            // another item may have the same identifier
            if ($this->duplicates) {
                $this->positions = null;
            } else {
                unset($this->positions[$id]);
            }
        } catch (\DomainException) {
            throw new \DomainException(\sprintf('Failed removing "%s" in "%s" collection: item does not exist.', $id, $this->getId()));
        }

        return $this;
    }

    /**
     * {@inheritdoc}
     *
     * @return T
     *
     * @throws \DomainException
     */
    public function get(string $id): ItemInterface
    {
        try {
            return $this->items[$this->getPosition($id)];
        } catch (\DomainException) {
            throw new \DomainException(\sprintf('Failed getting "%s" in "%s" collection: item does not exist.', $id, $this->getId()));
        }
    }

    /**
     * {@inheritdoc}
     *
     * @return array<int, int>
     */
    public function keys(): array
    {
        return array_keys($this->items);
    }

    /**
     * {@inheritdoc}
     *
     * @return T|null
     */
    public function first(): ?ItemInterface
    {
        if (\count($this->items) < 1) {
            return null;
        }
        $items = $this->items;

        return array_shift($items);
    }

    /**
     * {@inheritdoc}
     *
     * @return T|null
     */
    public function last(): ?ItemInterface
    {
        if (\count($this->items) < 1) {
            return null;
        }
        $items = $this->items;

        return array_pop($items);
    }

    /**
     * {@inheritdoc}
     */
    public function count(): int
    {
        return \count($this->items);
    }

    /**
     * {@inheritdoc}
     *
     * @return array<int, T>
     */
    public function toArray(): array
    {
        return $this->items;
    }

    /**
     * {@inheritdoc}
     */
    public function toJson(): string
    {
        return \sprintf("%s\n", json_encode($this->items));
    }

    /**
     * {@inheritdoc}
     *
     * @return \ArrayIterator<int, T>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->items);
    }

    /**
     * {@inheritdoc}
     */
    public function usort(?\Closure $callback = null): static
    {
        // sorts a copy of the items: the current collection must not be altered
        $items = $this->items;
        $callback ? usort($items, $callback) : usort($items, function ($a, $b) {
            if ($a == $b) {
                return 0;
            }

            return ($a < $b) ? -1 : 1;
        });

        return new static($this->getId(), $items); /** @phpstan-ignore-line */
    }

    /**
     * {@inheritdoc}
     */
    public function reverse(): static
    {
        return new static($this->getId(), array_reverse($this->items)); /** @phpstan-ignore-line */
    }

    /**
     * {@inheritdoc}
     */
    public function filter(\Closure $callback): static
    {
        return new static($this->getId(), array_filter($this->items, $callback)); /** @phpstan-ignore-line */
    }

    /**
     * {@inheritdoc}
     */
    public function map(\Closure $callback): static
    {
        return new static($this->getId(), array_map($callback, $this->items)); /** @phpstan-ignore-line */
    }

    /**
     * Implements \ArrayAccess.
     *
     * @param string $offset
     *
     * @return bool
     */
    #[\ReturnTypeWillChange]
    public function offsetExists($offset): bool
    {
        return $this->has((string) $offset);
    }

    /**
     * Implements \ArrayAccess.
     *
     * @param string $offset
     *
     * @return CollectionInterface|ItemInterface|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet($offset)
    {
        return $this->get((string) $offset);
    }

    /**
     * Implements \ArrayAccess.
     *
     * @param mixed         $offset
     * @param T             $value
     *
     * @SuppressWarnings(UnusedFormalParameter)
     */
    #[\ReturnTypeWillChange]
    public function offsetSet($offset, $value): void
    {
        $this->add($value);
    }

    /**
     * Implements \ArrayAccess.
     *
     * @param string $offset
     *
     * @return void
     */
    #[\ReturnTypeWillChange]
    public function offsetUnset($offset): void
    {
        $this->remove($offset);
    }

    /**
     * Returns the collection ID.
     *
     * @return string
     */
    public function __toString()
    {
        return $this->getId();
    }
}
