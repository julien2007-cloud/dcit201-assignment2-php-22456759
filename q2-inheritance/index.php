<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 2: Inheritance

declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

function yesNo(bool $value): string
{
    return $value ? 'yes' : 'no';
}

// A fixed date keeps the output the same every time the program runs.
$today = '2026-12-26';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.5, 'FD-002', '2026-12-20');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A16', 2400, 'SP-001', 24, 128);

echo '--- Summaries ---' . PHP_EOL;
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo PHP_EOL . "--- Expired on $today? ---" . PHP_EOL;
echo "{$rice->getSku()}: " . yesNo($rice->isExpired($today)) . PHP_EOL;
echo "{$milk->getSku()}: " . yesNo($milk->isExpired($today)) . PHP_EOL;
echo "{$milk->getSku()} on its expiry date: " . yesNo($milk->isExpired('2026-12-20')) . PHP_EOL;

echo PHP_EOL . '--- 10% discount on the phone ---' . PHP_EOL;
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;
echo 'getPrice(): ' . number_format($phone->getPrice(), 2) . PHP_EOL;

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "150% discount: {$e->getMessage()}" . PHP_EOL;
}

echo PHP_EOL . '--- A SmartPhone is a Product ---' . PHP_EOL;
echo 'phone instanceof SmartPhone: ' . yesNo($phone instanceof SmartPhone) . PHP_EOL;
echo 'phone instanceof ElectronicItem: ' . yesNo($phone instanceof ElectronicItem) . PHP_EOL;
echo 'phone instanceof Product: ' . yesNo($phone instanceof Product) . PHP_EOL;
echo 'phone instanceof FoodItem: ' . yesNo($phone instanceof FoodItem) . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . PHP_EOL;
