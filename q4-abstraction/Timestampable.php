<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 4: Abstraction

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
