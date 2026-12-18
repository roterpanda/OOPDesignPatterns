<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\OOPPrinciples\Coupling;

class SMSSender implements INotificationService
{
    public function sendNotification(string $message): void
    {
        echo 'Sending SMS with message: ' . $message . PHP_EOL;
    }
}