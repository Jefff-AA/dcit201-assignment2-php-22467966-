<?php
declare(strict_types=1);

// Name: Jephthah Akunnor Annor
// Student ID: 22467966
// Question 3: Polymorphism

require_once 'PaymentMethod.php';

echo "===== CHECKOUT PAYMENT METHODS =====\n\n";

// Create payment objects
$payments = [
    new MobileMoney(Network::MTN, "0241262967"),
    new CardPayment("1234567356123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

// Payment amount
$amount = 200.00;

$totalFees = 0.0;

// Process each payment
foreach ($payments as $payment) {

    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

// Display total fees
echo "\n===== TOTAL PAYMENT FEES =====\n";

echo "Total fees: GHS "
    . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\n===== INVALID PHONE NUMBER TEST =====\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "123456"
    );
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== TEST COMPLETE =====\n";
