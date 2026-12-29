// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 2 - Inheritance

<?php

require_once 'Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException(
                "Warranty months cannot be negative."
            );
        }
    }

    // Extend parent summary
    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Warranty: " . $this->warrantyMonths . " months";
    }
}
