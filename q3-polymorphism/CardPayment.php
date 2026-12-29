<?php

// Name: Obey Kian Billma
// Student ID: 22465364
// Question: 3 - Polymorphism

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod {
    public function getName(): string {
        return "Cash";
    }

    public function getFee(float $amount): float {
        return 0.0;
    }
}