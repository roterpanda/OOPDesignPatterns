<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Command\Undoable;

interface UndoableCommand extends Command
{
    function undo(): void;
}