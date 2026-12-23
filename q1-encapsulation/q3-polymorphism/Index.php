<?php
declare(strict_types=1);

// Name: Opoku Evans
// Student ID: 22460082
// Question: 3
require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'Checkout.php';

echo "<h2>ONLINE CHECKOUT SYSTEM</h2>";

// Create payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0;

// Process each payment method
echo "<h3>Payment Results</h3>";

foreach ($payments as $payment) {

    echo checkout($payment, $amount) . "<br><br>";

    $totalFees += $payment->getFee($amount);
}

// Display total fees
echo "<h3>Total Payment Fees</h3>";

echo "Total Fees: GHS " . number_format($totalFees, 2);

// Test invalid mobile money number
echo "<h3>Testing Invalid Mobile Money Number</h3>";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );

} catch (InvalidArgumentException $e) {

    echo "Invalid number rejected: " . $e->getMessage();
}