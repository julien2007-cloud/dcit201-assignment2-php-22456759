<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 3: Polymorphism

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.0;

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111111'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo '--- Checkout ---' . PHP_EOL;
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo PHP_EOL . '--- Total of all the fees ---' . PHP_EOL;
echo 'GHS ' . number_format($totalFees, 2) . PHP_EOL;

echo PHP_EOL . '--- Invalid mobile money numbers ---' . PHP_EOL;
foreach (['024123456', '2412345678', '02412E4567'] as $phone) {
    try {
        new MobileMoney(Network::Telecel, $phone);
        echo "$phone: accepted" . PHP_EOL;
    } catch (InvalidArgumentException $e) {
        echo "$phone: {$e->getMessage()}" . PHP_EOL;
    }
}
