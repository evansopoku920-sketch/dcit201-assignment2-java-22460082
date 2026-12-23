<?php
declare(strict_types=1);

// Name: Opoku Evans
// Student ID: 22460082
// Question: 4
trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}