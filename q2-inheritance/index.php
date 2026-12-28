<?php
declare(strict_types=1);

// Name: Belinda Avorgbedor
// Student ID: 22464745
// Question: 2 (Inheritance)

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== Q2: Campus Shop Products ===\n\n";

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');$milk = new FoodItem('Evaporated Milk', 25.50, 'FD-002', '2026-10-15');
$kettle = new ElectronicItem('Electric Kettle', 280.00, 'EL-001', 12);$phone = new SmartPhone('Galaxy A15', 2200.00, 'SP-001', 24, 128);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Expiry checks (today: {$today}):\n";
echo 'Jasmine Rice expired? ' . ($rice->isExpired($today) ? 'Yes' : 'No') . "\n";
echo 'Evaporated Milk expired? ' . ($milk->isExpired($today) ? 'Yes' : 'No') . "\n\n";

$phone->applyDiscount(15);
echo "SmartPhone after 15% discount:\n";
echo $phone->getSummary() . "\n\n";

echo "Inheritance checks for SmartPhone:\n";
echo 'instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'true' : 'false') . "\n";
echo 'instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";
