<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Command\Undoable;

interface Command
{
    public function execute(): void;
}