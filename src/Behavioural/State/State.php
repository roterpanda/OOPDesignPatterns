<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\State;

interface State extends \Stringable
{
    public function publish(): void;
}