<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\State;

readonly class PublishedState implements State
{
    public function __construct(private Document $document)
    {
    }

    public function publish(): void
    {
    }

    public function __toString(): string
    {
        return 'Published';
    }
}