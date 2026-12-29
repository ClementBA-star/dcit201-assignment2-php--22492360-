// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 3 - Polymorphism

<?php

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
