<?php

// Name: Obey Kian Billma
// Student ID: 22465364
// Question: 3 

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod {
    private string $cardNumber;

    public function __construct(string $cardNumber) {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float {
        return $amount * 0.025;
    }
}