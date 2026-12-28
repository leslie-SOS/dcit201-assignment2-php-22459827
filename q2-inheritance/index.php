<?php
// Agyekum Leslie  Student ID: 22459827  Question 2

declare(strict_types=1);

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "=== Question 2: Campus Shop Products Inheritance Test ===\n";

$today = "2026-12-28";

$expiredRice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-11-15");
$freshMilk = new FoodItem("Peak Evaporated Milk", 18.50, "FD-002", "2027-06-30");
$kettle = new ElectronicItem("Binatone Electric Kettle", 250.00, "EL-101", 12);
$phone = new SmartPhone("Samsung Galaxy A06", 1800.00, "SP-201", 24, 128);

echo $expiredRice->getSummary() . "\n";
echo $freshMilk->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Is {$expiredRice->getSku()} expired on {$today}? " . ($expiredRice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Is {$freshMilk->getSku()} expired on {$today}? " . ($freshMilk->isExpired($today) ? "Yes" : "No") . "\n\n";

$phone->applyDiscount(10.0);
echo "SmartPhone after 10% discount:\n";
echo $phone->getSummary() . "\n\n";

echo "Is SmartPhone an instance of Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Direct parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Direct parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
