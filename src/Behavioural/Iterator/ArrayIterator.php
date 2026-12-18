<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Iterator;

class ArrayIterator implements IIterator
{
    private int $index = 0;

    public function __construct(private readonly ShoppingList $shoppingList)
    {
    }

    public function next(): void
    {
        $this->index++;
    }

    public function hasNext(): bool
    {
        return $this->index < count($this->shoppingList->getItems());
    }

    public function current(): mixed
    {
        return $this->shoppingList->getItems()[$this->index];
    }
}