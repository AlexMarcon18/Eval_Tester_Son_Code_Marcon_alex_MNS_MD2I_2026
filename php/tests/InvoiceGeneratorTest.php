<?php

declare(strict_types=1);

namespace ProductCartProject\Tests;

use PHPUnit\Framework\TestCase;
use ProductCartProject\Models\Product;
use ProductCartProject\Services\CartCalculator;
use ProductCartProject\Services\DiscountService;
use ProductCartProject\Services\InvoiceGenerator;

class InvoiceGeneratorTest extends TestCase
{
    private string $filePath;
    private InvoiceGenerator $generator;

    protected function setUp(): void
    {
        // fichier temporaire unique pour chaque test
        $this->filePath = sys_get_temp_dir() . '/invoice-' . uniqid() . '.txt';

        // on utilise les vraies classes (pas de mock)
        $discountService = new DiscountService();
        $calculator = new CartCalculator($discountService);
        $this->generator = new InvoiceGenerator($calculator);
    }

    protected function tearDown(): void
    {
        // nettoyage du fichier apres chaque test
        if (file_exists($this->filePath)) {
            unlink($this->filePath);
        }
    }

    private function makeProduct(string $name, float $price, int $qty): Product
    {
        $p = new Product();
        $p->name = $name;
        $p->unitPrice = $price;
        $p->quantity = $qty;
        return $p;
    }

    public function testInvoiceFileIsCreated(): void
    {
        $products = [$this->makeProduct('Clavier', 50.0, 1)];

        $this->generator->generateInvoice($products, '', $this->filePath);

        $this->assertFileExists($this->filePath);
    }

    public function testFileContainsProductNames(): void
    {
        $products = [
            $this->makeProduct('Clavier', 50.0, 1),
            $this->makeProduct('Souris', 25.0, 2),
        ];

        $this->generator->generateInvoice($products, '', $this->filePath);

        $content = file_get_contents($this->filePath);

        $this->assertStringContainsString('Clavier', $content);
        $this->assertStringContainsString('Souris', $content);
    }

    public function testFileContainsCalculatedTotal(): void
    {
        $products = [
            $this->makeProduct('Clavier', 50.0, 1),
            $this->makeProduct('Souris', 25.0, 2),
        ];

        // WELCOME10 -> 100 - 10% = 90
        $this->generator->generateInvoice($products, 'WELCOME10', $this->filePath);

        $content = file_get_contents($this->filePath);

        $this->assertStringContainsString('90', $content);
    }

    public function testFileContainsDiscountCode(): void
    {
        $products = [$this->makeProduct('Ecran', 200.0, 1)];

        $this->generator->generateInvoice($products, 'VIP20', $this->filePath);

        $content = file_get_contents($this->filePath);

        $this->assertStringContainsString('VIP20', $content);
    }
}
