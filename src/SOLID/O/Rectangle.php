<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\SOLID\O;

class Rectangle extends Shape
{
    public function __construct(private float $width, private float $height)
    {
    }

    public function getWidth(): float
    {
        return $this->width;
    }

    public function getHeight(): float
    {
        return $this->height;
    }

    public function setWidth(float $width): void
    {
        $this->width = $width;
    }

    public function setHeight(float $height): void
    {
        $this->height = $height;
    }

    public function calculateArea(): float
    {
        return $this->width * $this->height;
    }
}