<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 2: Inheritance

declare(strict_types=1);

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths,
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", {$this->warrantyMonths} months warranty";
    }
}
