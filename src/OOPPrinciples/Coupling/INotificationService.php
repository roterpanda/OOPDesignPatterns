<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\OOPPrinciples\Coupling;

interface INotificationService
{
    public function sendNotification(string $message): void;
}