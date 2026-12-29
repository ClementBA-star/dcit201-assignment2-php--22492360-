// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 2 - Inheritance

<?php

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    // Get SKU
    final public function getSku(): string
    {
        return $this->sku;
    }

    // Get price
    final public function getPrice(): float
    {
        return $this->price;
    }

    // Apply discount
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price -= ($this->price * $percent / 100);
    }

    // Product summary
    public function getSummary(): string
    {
        return $this->name . " (" . $this->sku . ") - GHS "
            . number_format($this->price, 2);
    }
}
