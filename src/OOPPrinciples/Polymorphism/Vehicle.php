<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\OOPPrinciples\Polymorphism;

readonly class Vehicle
{
    public function __construct(private string $make)
    {
    }

    public function start(): void
    {
        echo 'Starting the ' . $this->make . PHP_EOL;
    }

    public function stop(): void
    {
        echo 'Stopping the ' . $this->make . PHP_EOL;
    }

    public function getMake(): string
    {
        return $this->make;
    }
}