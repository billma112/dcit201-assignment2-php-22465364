<?php


/*
Name: Obey Kian Billma
Student ID: 22465364
Question: 3 
*/
interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}