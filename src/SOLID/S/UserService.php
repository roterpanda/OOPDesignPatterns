<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\SOLID\S;

readonly class UserService
{
    public function __construct(private EmailSender $emailSender)
    {
    }

    public function register(User $user): void
    {
        // Register the user
        echo 'Registering user ' . $user->getUsername() . PHP_EOL;

        // Send the user a welcome email
        $this->emailSender->sendEmail($user->getEmail(), 'Welcome to our website!');
    }
}