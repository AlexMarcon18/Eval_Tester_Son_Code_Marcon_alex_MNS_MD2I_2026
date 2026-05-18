<?php

declare(strict_types=1);

namespace ProductCartProject\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use ProductCartProject\Interfaces\IDiscountService;
use ProductCartProject\Models\Product;
use ProductCartProject\Services\CartCalculator;

class CartCalculatorTest extends TestCase
{
    // helper pour creer un produit rapidement
    private function makeProduct(string $name, float $price, int $qty): Product
    {
        $p = new Product();
        $p->name = $name;
        $p->unitPrice = $price;
        $p->quantity = $qty;
        return $p;
    }

    // mock qui renvoie toujours 0 (pas de reduction)
    private function noDiscount(): IDiscountService
    {
        $mock = $this->createMock(IDiscountService::class);
        $mock->method('getDiscountRate')->willReturn(0.0);
        return $mock;
    }

    public function testEmptyCartReturnsZero(): void
    {
        $calculator = new CartCalculator($this->noDiscount());

        $result = $calculator->calculateTotal([], '');

        $this->assertEquals(0.0, $result);
    }

    public function testCartWithoutDiscountReturnsCorrectTotal(): void
    {
        $calculator = new CartCalculator($this->noDiscount());

        $products = [
            $this->makeProduct('Clavier', 50.0, 1),
            $this->makeProduct('Souris', 25.0, 2),
        ];

        $result = $calculator->calculateTotal($products, '');

        // 50 + (25 * 2) = 100
        $this->assertEquals(100.0, $result);
    }

    public function testWelcome10CodeAppliesTenPercentDiscount(): void
    {
        $mock = $this->createMock(IDiscountService::class);
        $mock->method('getDiscountRate')
            ->with('WELCOME10')
            ->willReturn(0.10);

        $calculator = new CartCalculator($mock);

        $products = [$this->makeProduct('Clavier', 100.0, 1)];

        $result = $calculator->calculateTotal($products, 'WELCOME10');

        // 100 - 10% = 90
        $this->assertEquals(90.0, $result);
    }

    public function testVip20CodeAppliesTwentyPercentDiscount(): void
    {
        $mock = $this->createMock(IDiscountService::class);
        $mock->method('getDiscountRate')
            ->with('VIP20')
            ->willReturn(0.20);

        $calculator = new CartCalculator($mock);

        $products = [$this->makeProduct('Souris', 50.0, 2)];

        $result = $calculator->calculateTotal($products, 'VIP20');

        // 100 - 20% = 80
        $this->assertEquals(80.0, $result);
    }

    public function testUnknownCodeAppliesNoDiscount(): void
    {
        $mock = $this->createMock(IDiscountService::class);
        $mock->method('getDiscountRate')
            ->with('BIDON')
            ->willReturn(0.0);

        $calculator = new CartCalculator($mock);

        $products = [$this->makeProduct('Ecran', 200.0, 1)];

        $result = $calculator->calculateTotal($products, 'BIDON');

        $this->assertEquals(200.0, $result);
    }

    public function testNegativePriceThrowsException(): void
    {
        $calculator = new CartCalculator($this->noDiscount());

        $products = [$this->makeProduct('Produit', -10.0, 1)];

        $this->expectException(InvalidArgumentException::class);

        $calculator->calculateTotal($products, '');
    }

    public function testNegativeQuantityThrowsException(): void
    {
        $calculator = new CartCalculator($this->noDiscount());

        $products = [$this->makeProduct('Produit', 10.0, -3)];

        $this->expectException(InvalidArgumentException::class);

        $calculator->calculateTotal($products, '');
    }
}
