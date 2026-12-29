<?php

/*
Name: Obey Kian Billma
Student ID: 22465364
question : 2
*/
class Product {
    protected string $name;
protected float $price;
private string $sku;
public function __construct(string $name, float $price, string $sku) {
    $this->name = $name;
    $this->price = $price;
    $this->sku = $sku;
}
final public function getSku(): string {
    return $this->sku;
}

public function getPrice(): float {
    return $this->price;
}

public function getSummary(): string {
    return $this->name . " (" . $this->sku . ") - GHS " . number_format($this->price, 2);
}
public function applyDiscount(float $percent): void {
    if ($percent >= 0 && $percent <= 100) {
        $this->price -= $this->price * ($percent / 100);
    }
}
   















}