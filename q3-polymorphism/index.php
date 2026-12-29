// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 3 - Polymorphism

<?php

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

echo "===== ONLINE CHECKOUT SYSTEM =====\n\n";

// Create payment objects
$payments = [

    new MobileMoney(Network::MTN, "0248794567"),

    new CardPayment("1134227610349678"),

    new CashPayment(),

    new BankTransfer("GCB")
];

// Set checkout amount
$amount = 300.00;

// Variable to store total fees
$totalFees = 0.0;

// Process each payment method
echo "===== PAYMENT DETAILS =====\n\n";

foreach ($payments as $payment) {

    echo checkout($payment, $amount) . "\n";

    echo "-----------------------------\n";

    // Calculate total fees
    $totalFees += $payment->getFee($amount);
}

// Display total fees
echo "\n===== TOTAL PAYMENT FEES =====\n";

echo "Total Fees: GHS "
    . number_format($totalFees, 2) . "\n\n";

// Test invalid mobile money number
echo "===== MOBILE MONEY VALIDATION =====\n";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "112233"
    );

    echo "Payment created successfully.";
} catch (InvalidArgumentException $e) {

    echo "Rejected: " . $e->getMessage() . "\n";
}

echo "\n===== END OF CHECKOUT SYSTEM =====\n";
