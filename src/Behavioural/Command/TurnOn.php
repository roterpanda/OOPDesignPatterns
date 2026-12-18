<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Command;

readonly class TurnOn implements Command
{
    public function __construct(private Light $light)
    {
    }

    public function execute(): void
    {
        $this->light->turnOn();
    }
}