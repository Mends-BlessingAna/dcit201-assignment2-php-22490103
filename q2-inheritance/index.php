<?php
declare(strict_types=1);

// Name: Mends Blessing Ana
// Student ID: 22490103
// Question 2: Inheritance - Test Program

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== CAMPUS SHOP PRODUCTS ===\n";

$rice = new FoodItem(
    "Royal Aroma Rice 5kg",
    150.00,
    "FD-001",
    "2027-06-30"
);

$margarine = new FoodItem(
    "Blue Band Margarine",
    35.00,
    "FD-002",
    "2026-12-20"
);

$microwave = new ElectronicItem(
    "Nasco Microwave",
    950.00,
    "EL-001",
    24
);

$phone = new SmartPhone(
    "iPhone 17 Pro Max",
    18500.00,
    "SP-001",
    12,
    256
);

echo $rice->getSummary() . "\n";
echo $margarine->getSummary() . "\n";
echo $microwave->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nChecking food expiry dates:\n";

$today = "2026-12-28";

echo "Today's date: $today\n";

echo "Rice expired: "
    . ($rice->isExpired($today) ? "Yes" : "No") . "\n";

echo "Margarine expired: "
    . ($margarine->isExpired($today) ? "Yes" : "No") . "\n";

echo "\nApplying a 10% discount to the smartphone:\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

echo "Phone SKU: {$phone->getSku()}\n";
echo "Discounted price: GHS {$phone->getPrice()}\n";

echo "\nTesting inheritance:\n";

echo "SmartPhone is a Product: ";
var_dump($phone instanceof Product);

echo "SmartPhone is an ElectronicItem: ";
var_dump($phone instanceof ElectronicItem);

echo "Parent of SmartPhone: "
    . get_parent_class($phone) . "\n";

echo "Parent of ElectronicItem: "
    . get_parent_class(ElectronicItem::class) . "\n";