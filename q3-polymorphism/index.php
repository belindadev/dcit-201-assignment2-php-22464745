<?php
declare(strict_types=1);

// Name: Belinda Avorgbedor
// Student ID: 22464745
// Question: 3 (Polymorphism)

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Method: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

echo "=== Q3: Checkout Payment Methods ===\n\n";

$amount = 200.00;
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111 2222 3333 4444'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("\nTotal of all fees: GHS %.2f\n\n", $totalFees);

echo "Testing invalid Mobile Money phone number:\n";
try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Caught InvalidArgumentException: ' . $e->getMessage() . "\n";
}
