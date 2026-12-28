<?php
// Name: Gyimah Jesse Kofi
// Student ID: 22481485
// Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-12-31");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-11-30");
$kettle = new ElectronicItem("Electric Kettle", 180, "EL-001", 12);
$phone = new SmartPhone("Tecno Spark", 1500, "PH-001", 12, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = date("Y-m-d");
foreach ([$rice, $milk] as $food) {
    echo "{$food->getSku()} expired? " . ($food->isExpired($today) ? "Yes" : "No") . "\n";
}

$phone->applyDiscount(10);
echo "After 10% discount: {$phone->getSummary()}\n";

echo "Phone is a Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
