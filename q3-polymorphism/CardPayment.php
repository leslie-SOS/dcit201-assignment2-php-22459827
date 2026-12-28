<?php
// Agyekum Leslie  Student ID: 22459827  Question 3

declare(strict_types=1);

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {}

    public function getName(): string
    {
        $last4 = substr($this->cardNumber, -4);
        return "Card (****{$last4})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
