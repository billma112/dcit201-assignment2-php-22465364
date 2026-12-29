<?php
// Name: Obey Kian Billma
// Student ID: 22465364
// Question: 3 

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod {
    private string $bankName;

    public function __construct(string $bankName) {
        $this->bankName = $bankName;
    }

    public function getName(): string {
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float {
        return 3.50;
    }
}