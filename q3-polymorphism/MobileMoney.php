// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 3 - Polymorphism

<?php

require_once 'PaymentMethod.php';
require_once 'Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must contain 10 digits and start with 0."
            );
        }
    }

    public function getName(): string
    {
        return $this->network->value
            . " Mobile Money (ending "
            . substr($this->phone, -4) . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
