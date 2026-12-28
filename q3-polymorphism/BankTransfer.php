<?php
declare(strict_types=1);

// Name: Belinda Avorgbedor
// Student ID: 22464745
// Question: 3 (Polymorphism)

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
