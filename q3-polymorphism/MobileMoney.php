<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 3: Polymorphism

declare(strict_types=1);

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone,
    ) {
        if (preg_match('/^0\d{9}\z/', $phone) !== 1) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0');
        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    // 1% of the amount
    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}
