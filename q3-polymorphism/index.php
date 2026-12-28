<?php
declare(strict_types=1);

// Name: Mends Blessing Ana
// Student ID: 22490103
// Question 3: Polymorphism - Test Program

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "=== CHECKOUT PAYMENT METHODS ===\n\n";

$paymentMethods = [
    new MobileMoney(Network::Telecel, "0200001234"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("Ecobank")
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($paymentMethods as $method) {
    echo checkout($method, $amount) . "\n";

    $totalFees += $method->getFee($amount);
}

echo "\nTotal fees: GHS "
    . number_format($totalFees, 2) . "\n";

echo "\nTesting invalid mobile money number:\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "123456789"
    );
} catch (InvalidArgumentException $e) {
    echo "Error: {$e->getMessage()}\n";
}