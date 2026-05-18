<?php

declare(strict_types=1);

namespace ProductCartProject\Tests;

use PHPUnit\Framework\TestCase;
use ProductCartProject\Services\DiscountService;

class DiscountServiceTest extends TestCase
{
    private DiscountService $service;

    protected function setUp(): void
    {
        $this->service = new DiscountService();
    }

    public function testWelcome10ReturnsCorrectRate(): void
    {
        $rate = $this->service->getDiscountRate('WELCOME10');

        $this->assertEquals(0.10, $rate);
    }

    public function testVip20ReturnsCorrectRate(): void
    {
        $rate = $this->service->getDiscountRate('VIP20');

        $this->assertEquals(0.20, $rate);
    }

    public function testUnknownCodeReturnsZero(): void
    {
        $rate = $this->service->getDiscountRate('INVALID');

        $this->assertEquals(0.0, $rate);
    }
}
