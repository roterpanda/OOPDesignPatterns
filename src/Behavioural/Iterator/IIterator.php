<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Iterator;

interface IIterator
{
    function next(): void;
    function hasNext(): bool;
    function current(): mixed;
}