// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 2 - Inheritance

<?php

require_once 'Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException(
                "Expiry date must be in Y-m-d format."
            );
        }

        $this->expiryDate = $expiryDate;
    }

    // Check whether food is expired
    public function isExpired(string $today): bool
    {
        $date = DateTime::createFromFormat('!Y-m-d', $today);

        if (!$date || $date->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException(
                "Today's date must be in Y-m-d format."
            );
        }

        return $this->expiryDate < $today;
    }

    // Extend parent summary
    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Expiry Date: " . $this->expiryDate;
    }
}
