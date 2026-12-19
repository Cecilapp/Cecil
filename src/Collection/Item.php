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
 * Item class.
 *
 * Represents an item in a collection, implementing the ArrayAccess interface
 * to allow array-like access to its properties.
 */
class Item implements ItemInterface
{
    /**
     * Item's identifier.
     * @var string
     */
    protected $id;

    /**
     * Number of identifiers changed (after the first one), used by collections to keep their index up to date.
     */
    private static int $idChanges = 0;

    /**
     * Whether the identifier has been set.
     */
    private bool $hasId = false;
    /**
     * Item's properties.
     * @var array<string, mixed>
     */
    protected $properties = [];

    public function __construct(string $id)
    {
        $this->setId($id);
    }

    /**
     * {@inheritdoc}
     */
    public function setId(string $id): static
    {
        if ($this->hasId && $this->id !== $id) {
            self::$idChanges++;
        }
        $this->id = $id;
        $this->hasId = true;

        return $this;
    }

    /**
     * Returns the number of identifiers changed, for all items.
     */
    public static function getIdChanges(): int
    {
        return self::$idChanges;
    }

    /**
     * {@inheritdoc}
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * Implements \ArrayAccess.
     *
     * @param mixed $offset
     *
     * @return bool
     */
    #[\ReturnTypeWillChange]
    public function offsetExists($offset): bool
    {
        return \array_key_exists($offset, $this->properties);
    }

    /**
     * Implements \ArrayAccess.
     *
     * @param mixed $offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet($offset)
    {
        return $this->properties[$offset];
    }

    /**
     * Implements \ArrayAccess.
     *
     * @param mixed $offset
     * @param mixed $value
     */
    #[\ReturnTypeWillChange]
    public function offsetSet($offset, $value): void
    {
        $this->properties[$offset] = $value;
    }

    /**
     * Implements \ArrayAccess.
     *
     * @param mixed $offset
     */
    #[\ReturnTypeWillChange]
    public function offsetUnset($offset): void
    {
        unset($this->properties[$offset]);
    }

    /**
     * {@inheritdoc}
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->properties;
    }
}
