<?php
declare(strict_types=1);

// Name: [Your Full Name]
// Student ID: 22453123
// Question: 2 - Inheritance Testing

require_once __DIR__ . "/FoodItem.php";
require_once __DIR__ . "/SmartPhone.php";

// Create food items

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-12-01"
);

$food2 = new FoodItem(
    "Milk",
    35.00,
    "FD-002",
    "2027-06-30"
);

// Create an electronic item

$electronic = new ElectronicItem(
    "Laptop",
    4500.00,
    "EL-001",
    12
);

// Create a smartphone

$phone = new SmartPhone(
    "Samsung Galaxy",
    3000.00,
    "SP-001",
    24,
    256
);

// Display product summaries

echo "CAMPUS SHOP PRODUCTS\n";
echo "--------------------\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates

$today = "2026-12-27";

echo "\nChecking expiry dates:\n";

echo "Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milk expired: ";
var_dump($food2->isExpired($today));

// Apply discount to smartphone

echo "\nPhone before discount:\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "\nPhone after 10% discount:\n";
echo $phone->getSummary() . "\n";

// Test inheritance using instanceof

echo "\nInheritance tests:\n";

echo "SmartPhone is a Product: ";
var_dump($phone instanceof Product);

echo "SmartPhone is an ElectronicItem: ";
var_dump($phone instanceof ElectronicItem);

// Check the direct parent class

echo "Direct parent class: ";
echo get_parent_class($phone) . "\n";

echo "Parent of ElectronicItem: ";
echo get_parent_class(ElectronicItem::class) . "\n";