<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use ProductCartProject\Models\Product;
use ProductCartProject\Services\CartCalculator;
use ProductCartProject\Services\DiscountService;
use ProductCartProject\Services\InvoiceGenerator;

$discountService = new DiscountService();
$calculator = new CartCalculator($discountService);
$generator = new InvoiceGenerator($calculator);

$clavier = new Product();
$clavier->name = 'Clavier';
$clavier->unitPrice = 50.0;
$clavier->quantity = 1;

$souris = new Product();
$souris->name = 'Souris';
$souris->unitPrice = 25.0;
$souris->quantity = 2;

$products = [$clavier, $souris];

$outputPath = __DIR__ . '/facture.txt';
$generator->generateInvoice($products, 'WELCOME10', $outputPath);

echo "Facture générée : {$outputPath}" . PHP_EOL;
