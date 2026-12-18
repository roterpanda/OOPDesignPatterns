<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Command\Undoable;

use roterpanda\Designpatterns\Behavioural\Command\Undoable\Command;

readonly class UndoCommand implements Command
{

    public function __construct(private History $history)
    {
    }

    public function execute(): void
    {
       if ($this->history->size() > 0) {
           $lastCommand = $this->history->pop();
           $lastCommand->undo();
       }
    }
}