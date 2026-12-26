<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 3: Polymorphism

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
