<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\OOPPrinciples\Composition;

class Wheel
{
    public function rotate(): void
    {
        echo 'Wheel rotating' . PHP_EOL;
    }
}