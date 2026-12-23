<?php
declare(strict_types=1);

// Name: Opoku Evans
// Student ID: 22460082
// Question: 2
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "<h2>CAMPUS SHOP PRODUCTS</h2>";

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-10-15"
);

$food2 = new FoodItem(
    "Milo 500g",
    45.00,
    "FD-002",
    "2027-12-30"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    3500.00,
    "SP-001",
    12,
    256
);

// Print product summaries
echo "<h3>Product Summaries</h3>";

echo $food1->getSummary() . "<br><br>";
echo $food2->getSummary() . "<br><br>";
echo $electronic->getSummary() . "<br><br>";
echo $phone->getSummary() . "<br><br>";

// Check expiry dates
echo "<h3>Food Expiry Checks</h3>";

$today = date("Y-m-d");

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "<br>Milo expired: ";
var_dump($food2->isExpired($today));

// Apply discount to smartphone
echo "<h3>Smartphone Discount</h3>";

echo "Before discount:<br>";
echo $phone->getSummary() . "<br><br>";

$phone->applyDiscount(10);

echo "After 10% discount:<br>";
echo $phone->getSummary() . "<br><br>";

// Test inheritance
echo "<h3>Inheritance Tests</h3>";

echo "Is SmartPhone a Product? ";

var_dump($phone instanceof Product);

echo "<br>Is SmartPhone an ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "<br>Parent class of SmartPhone: ";

echo get_parent_class($phone);