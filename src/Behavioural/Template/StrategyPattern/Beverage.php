<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Template\StrategyPattern;

interface Beverage
{
    function prepare(): void;
}