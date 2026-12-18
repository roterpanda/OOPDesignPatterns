<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\SOLID\I;

interface IShape3D
{
    public function getArea(): float;
    public function getVolume(): float;

}