<?php

// Name: Obey Kian Billma
// Student ID: 22465364
// Question: 3 

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'Checkout.php';

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$totalFees = 0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . PHP_EOL;
    $totalFees += $payment->getFee(200.00);
}

echo "Total fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money number rejected." . PHP_EOL;
}