<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 3: Polymorphism

declare(strict_types=1);

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    // Only the last 4 digits are shown.
    public function getName(): string
    {
        return 'Card ending in ' . substr($this->cardNumber, -4);
    }

    // 2.5% of the amount
    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
