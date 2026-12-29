// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 2 - Inheritance

<?php

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCT SYSTEM =====\n\n";

// Create two food items
$food1 = new FoodItem(
    "Royal Aroma 5kg",
    100.00,
    "FD-200",
    "2025-06-15"
);

$food2 = new FoodItem(
    "Frytol Vegetable Oil 1L",
    50.00,
    "FD-201",
    "2027-12-31"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "Samsung 55-inch QLED TV",
    9000.00,
    "EL-010",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Iphone 18promax",
    20000.00,
    "SP-001",
    24,
    256
);

// Display product summaries
echo "===== PRODUCT SUMMARIES =====\n\n";

echo $food1->getSummary() . "\n\n";

echo $food2->getSummary() . "\n\n";

echo $electronic->getSummary() . "\n\n";

echo $phone->getSummary() . "\n\n";

// Check food expiry
echo "===== FOOD EXPIRY CHECK =====\n";

$today = date('Y-m-d');

echo "Royal Aroma expired: ";
echo $food1->isExpired($today) ? "Yes" : "No";

echo "\n";

echo "Frytol Vegetable Oil expired: ";
echo $food2->isExpired($today) ? "Yes" : "No";

echo "\n\n";

// Apply discount to smartphone
echo "===== SMARTPHONE DISCOUNT =====\n";

echo "Original Price: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

echo "\nUpdated Smartphone Summary:\n";

echo $phone->getSummary() . "\n\n";

// Demonstrate inheritance
echo "===== INHERITANCE TEST =====\n";

echo "Is SmartPhone a Product? ";

var_export($phone instanceof Product);

echo "\n";

echo "Is SmartPhone an ElectronicItem? ";

var_export($phone instanceof ElectronicItem);

echo "\n";

echo "Is SmartPhone a SmartPhone? ";

var_export($phone instanceof SmartPhone);

echo "\n\n";

// Display parent class
echo "Parent class of SmartPhone: ";

echo get_parent_class($phone);

echo "\n\n";

// Display parent class of ElectronicItem
echo "Parent class of ElectronicItem: ";

echo get_parent_class('ElectronicItem');

echo "\n\n";

echo "===== END OF TESTING =====\n";
