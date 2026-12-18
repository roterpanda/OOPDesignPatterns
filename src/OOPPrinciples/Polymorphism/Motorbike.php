<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\OOPPrinciples\Polymorphism;

readonly class Motorbike extends Vehicle
{
    public function __construct(string $make, private string $type)
    {
        parent::__construct($make);
    }

    public function getType(): string
    {
        return $this->type;
    }

    #[\Override]
    public function start(): void
    {
        echo 'Starting the ' . $this->getMake() . ' ' . $this->getType() . PHP_EOL;
    }
}