<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\SOLID\O;

enum ShapeType
{
    case Circle;
    case Rectangle;

    public function toString(): string
    {
        return match ($this) {
            self::Circle => 'Circle',
            self::Rectangle => 'Rectangle',
        };
    }
}