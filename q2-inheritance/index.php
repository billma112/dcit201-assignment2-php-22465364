<?php

/*
Name: Obey Kian Billma
Student ID: 22465364
question : 2
*/

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$food1 = new FoodItem("Jasmine Rice", 120.00, "FD-001", "2026-12-20");

$food2 = new FoodItem("Milk", 25.00, "FD-002", "2027-06-30");

$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

$phone = new SmartPhone("Samsung", 6000.00, "SP-001", 12, 256);


echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo "Food 1 expired: ";
var_dump($food1->isExpired("2026-12-29"));

echo "Food 2 expired: ";
var_dump($food2->isExpired("2026-12-29"));

$phone->applyDiscount(10);
echo "Phone after 10% discount: " . $phone->getSummary() . PHP_EOL;

echo "Is phone a Product? ";
var_dump($phone instanceof Product);

echo "Phone's direct parent class: " . get_parent_class($phone) . PHP_EOL;