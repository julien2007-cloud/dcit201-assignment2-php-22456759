<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 3: Polymorphism

declare(strict_types=1);

// Works with any PaymentMethod and never checks which class it was given.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee,
    );
}
