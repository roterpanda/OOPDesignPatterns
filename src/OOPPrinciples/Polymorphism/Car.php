<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\OOPPrinciples\Polymorphism;

readonly class Car extends Vehicle
{
    public function __construct(string $make, private int $numberOfDoors)
    {
        parent::__construct($make);
    }

    public function getNumberOfDoors(): int
    {
        return $this->numberOfDoors;
    }

    #[\Override]
    public function start(): void
    {
        echo 'Starting the ' . $this->getMake() . ' with ' . $this->getNumberOfDoors() . ' doors.' . PHP_EOL;
    }
}