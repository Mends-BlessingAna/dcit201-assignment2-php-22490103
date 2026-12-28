<?php
declare(strict_types=1);

// Name: Mends Blesssing Ana
// Student ID: 22490103
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}