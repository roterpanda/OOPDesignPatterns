<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Strategy;

interface ICompressor
{
    public function compress(): void;
}