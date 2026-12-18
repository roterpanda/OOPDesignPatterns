<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\OOPPrinciples\Inheritance;

readonly class Bike extends Vehicle
{
    public function __construct(string $make, string $model, string $color, int $year, private string $type)
    {
        parent::__construct($make, $model, $color, $year);
    }

    public function getType(): string
    {
        return $this->type;
    }
}