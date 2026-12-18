<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\State;

readonly class DraftState implements State
{
    public function __construct(private Document $document)
    {
    }

    public function publish(): void
    {
        $this->document->setState(new ModerationState($this->document));
    }

    public function __toString(): string
    {
        return 'Draft';
    }
}