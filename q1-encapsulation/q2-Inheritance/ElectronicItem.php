<?php
declare(strict_types=1);

// Name: Opoku Evans
// Student ID: 22460082
// Question: 2
require_once 'Product.php';

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Warranty: " . $this->warrantyMonths . " months";
    }
}