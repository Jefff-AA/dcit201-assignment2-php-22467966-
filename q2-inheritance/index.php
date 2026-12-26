<?php
declare(strict_types=1);

// Name: Jephthah Akunnor Annor
// Student ID: 22467966
// Question 2: Inheritance

require_once 'Product.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

// Create two food items
$food1 = new FoodItem(
    "Red Eagle Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-15"
);

$food2 = new FoodItem(
    "Plantain Chips 500g",
    25.00,
    "FD-002",
    "2027-12-30"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Iphone 13",
    3500.00,
    "SP-001",
    12,
    256
);

// Display product summaries
echo "===== PRODUCT SUMMARIES =====\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\n===== FOOD EXPIRY CHECK =====\n";

$today = "2026-12-26";

echo "Red Eagle Rice expired: ";
var_dump($food1->isExpired($today));

echo "Plantain Chips expired: ";
var_dump($food2->isExpired($today));

// Apply discount to smartphone
echo "\n===== SMARTPHONE DISCOUNT =====\n";

echo "Original price: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

echo $phone->getSummary() . "\n";

// Test inheritance
echo "\n===== INHERITANCE TEST =====\n";

echo "Is SmartPhone a Product? ";

var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "Parent class of SmartPhone: "
    . get_parent_class($phone) . "\n";

echo "===== TEST COMPLETE =====\n";
