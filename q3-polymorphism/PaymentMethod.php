<?php
declare(strict_types=1);

// Name: Belinda Avorgbedor
// Student ID: 22464745
// Question: 3 (Polymorphism)

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
