<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\OOPPrinciples\Inheritance;

readonly class Car extends Vehicle
{
    public function __construct(string $make, string $model, string $color, int $year, private string $licensePlate)
    {
        parent::__construct($make, $model, $color, $year);
    }

    public function getLicensePlate(): string
    {
        return $this->licensePlate;
    }
}