<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 2: Inheritance

declare(strict_types=1);

class FoodItem extends Product
{
    // $expiryDate is in Y-m-d format, for example 2027-03-31.
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate,
    ) {
        parent::__construct($name, $price, $sku);
    }

    // Dates in Y-m-d format compare correctly as text.
    // The item can still be sold on its expiry date.
    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", expires {$this->expiryDate}";
    }
}
