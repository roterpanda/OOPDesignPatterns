<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\SOLID\L;

class Rectangle extends Shape
{
    public function __construct(private float $width, private float $height)
    {
    }

    public function getArea(): float
    {
        return $this->width * $this->height;
    }

    public function getWidth(): float
    {
        return $this->width;
    }

    public function setWidth(float $width): void
    {
        $this->width = $width;
    }

    public function getHeight(): float
    {
        return $this->height;
    }

    public function setHeight(float $height): void
    {
        $this->height = $height;
    }
}