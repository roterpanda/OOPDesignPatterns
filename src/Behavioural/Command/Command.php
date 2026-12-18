<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Command;

interface Command
{
    public function execute(): void;
}