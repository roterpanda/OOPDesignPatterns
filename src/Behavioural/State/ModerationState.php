<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\State;

readonly class ModerationState implements State
{
    public function __construct(private Document $document)
    {
    }

    public function publish(): void
    {
        if ($this->document->getCurrentUserRole() === UserRoles::Admin) {
            $this->document->setState(new PublishedState($this->document));
        }
    }

    public function __toString(): string
    {
        return 'Moderation';
    }
}