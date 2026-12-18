<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\SOLID\D;

readonly class Car
{
    public function __construct(private IEngine $engine)
    {
    }

    public function start(): void
    {
        $this->engine->start();
        echo 'Car started' . PHP_EOL;
    }
}