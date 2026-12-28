<?php
// Agyekum Leslie  Student ID: 22459827  Question 2

declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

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
        $formattedPrice = number_format($this->price, 2, '.', '');
        return "{$this->name} ({$this->sku}) - GHS {$formattedPrice}";
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent > 0 && $percent <= 100) {
            $this->price -= $this->price * ($percent / 100);
        }
    }
}
