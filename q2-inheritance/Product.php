<?php
declare(strict_types=1);

// Name: Belinda Avorgbedor
// Student ID: 22464745
// Question: 2 (Inheritance)

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if ($price < 0) {
            throw new InvalidArgumentException('Price cannot be negative.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        $formattedPrice = number_format($this->price, 2);
        return "{$this->name} ({$this->sku}) - GHS {$formattedPrice}";
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 \vert{}\vert{}$percent > 100) {
            throw new InvalidArgumentException('Discount percent must be between 0 and 100.');
        }

        $this->price = round($this->price * (1 -$percent / 100), 2);
    }
}
