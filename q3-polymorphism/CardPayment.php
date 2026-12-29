// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 3 - Polymorphism

<?php

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {}

    public function getName(): string
    {
        return "Card Payment (ending "
            . substr($this->cardNumber, -4) . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
