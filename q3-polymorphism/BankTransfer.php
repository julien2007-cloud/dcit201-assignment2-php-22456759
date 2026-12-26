<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 3: Polymorphism

declare(strict_types=1);

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank transfer ({$this->bankName})";
    }

    // The same fee for every amount
    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
