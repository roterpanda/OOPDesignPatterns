<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\State;

class Document
{
    private State $state;

    public function __construct(private UserRoles $currentUserRole)
    {
        $this->state = new DraftState($this);
    }

    public function getState(): State
    {
        return $this->state;
    }

    public function publish(): void
    {
        $this->state->publish();
    }

    public function setState(State $state): void
    {
        $this->state = $state;
    }

    public function setCurrentUserRole(UserRoles $currentUserRole): void
    {
        $this->currentUserRole = $currentUserRole;
    }

    public function getCurrentUserRole(): UserRoles
    {
        return $this->currentUserRole;
    }
}