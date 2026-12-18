<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Memento;

/**
 * Represents the caretaker class in the memento pattern.
 */
class History
{
    private array $states = [];

    public function __construct(private readonly Editor $editor)
    {
    }

    public function backup(): void
    {
        $this->states[] = $this->editor->createState();
    }

    public function undo(): void
    {
        if (empty($this->states)) {
            return;
        }

        $prevState = array_pop($this->states);
        $this->editor->restore($prevState);
    }

    public function showHistory(): void
    {
        echo 'History:' . PHP_EOL;
        foreach ($this->states as $state) {
            echo 'Name: ' . $state->getName() . PHP_EOL;
        }
    }

}