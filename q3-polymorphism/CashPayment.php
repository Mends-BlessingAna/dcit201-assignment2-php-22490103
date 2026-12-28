<?php
declare(strict_types=1);

// Name: Blessing Ana Mends
// Student ID: 22490103
// Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}