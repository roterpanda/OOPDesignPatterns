<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\OOPPrinciples\Coupling;

readonly class Order
{
    public function __construct(private INotificationService $notificationService)
    {
    }

    public function placeOrder(): void
    {
        $this->notificationService->sendNotification('Your order has been placed.');
    }
}