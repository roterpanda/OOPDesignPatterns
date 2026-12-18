<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Strategy;

class CompressorMOV implements ICompressor
{
    public function compress(): void
    {
        echo 'Compressing file to MOV..' . PHP_EOL;
    }
}