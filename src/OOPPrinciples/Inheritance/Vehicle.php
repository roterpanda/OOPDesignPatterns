<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\OOPPrinciples\Inheritance;

readonly class Vehicle
{
    public function __construct(
        private string $make,
        private string $model,
        private string $color,
        private int $year
    )
    {
    }

    public function getMake(): string
    {
        return $this->make;
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function drive(): void
    {
        echo 'Driving the ' . $this->year . ' ' . $this->make . ' ' . $this->model . PHP_EOL;
    }
}