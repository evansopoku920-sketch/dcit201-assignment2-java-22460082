<?php
declare(strict_types=1);

// Name: Opoku Evans
// Student ID: 22460082
// Question: 3
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}