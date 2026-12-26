<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 3: Polymorphism

declare(strict_types=1);

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
