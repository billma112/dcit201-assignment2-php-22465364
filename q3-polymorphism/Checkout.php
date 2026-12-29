<?php

// Name: Obey Kian Billma
// Student ID: 22465364
// Question: 3

require_once 'PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Method: " . $method->getName()
        . " | Amount: GHS " . number_format($amount, 2)
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($total, 2);
}