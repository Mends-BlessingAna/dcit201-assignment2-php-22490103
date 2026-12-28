<?php
declare(strict_types=1);

// Name: Mends Blessing Ana
// Student ID: 22490103
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf(
            "%s (%s) - GHS %.2f",
            $this->name,
            $this->sku,
            $this->price
        );
    }

    public function applyDiscount(float $percent): void
    {
        if (!is_finite($percent) || $percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price = round(
            $this->price * (1 - $percent / 100),
            2
        );
    }
}