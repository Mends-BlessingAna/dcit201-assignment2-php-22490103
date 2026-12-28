<?php
declare(strict_types=1);

// Name: Mends Blessing Ana
// Student ID: 22490103
// Question 3: Polymorphism

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0[0-9]{9}$/D', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must contain 10 digits and start with 0."
            );
        }
    }

    public function getName(): string
    {
        return $this->network->value
            . " Mobile Money (" . $this->phone . ")";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}