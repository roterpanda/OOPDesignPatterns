<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Observer;

interface Observer
{
    function update(): void;
}