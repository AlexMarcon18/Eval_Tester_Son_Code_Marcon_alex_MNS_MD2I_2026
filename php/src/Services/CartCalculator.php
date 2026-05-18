<?php

declare(strict_types=1);

namespace ProductCartProject\Services;

use InvalidArgumentException;
use ProductCartProject\Interfaces\IDiscountService;
use ProductCartProject\Models\Product;

class CartCalculator
{
    public function __construct(
        private readonly IDiscountService $discountService
    ) {
    }

    /**
     * @param list<Product> $products
     */
    public function calculateTotal(array $products, string $discountCode): float
    {
        if (count($products) === 0) {
            return 0.0;
        }

        $total = 0.0;

        foreach ($products as $product) {
            if ($product->unitPrice < 0) {
                throw new InvalidArgumentException('Product price cannot be negative.');
            }

            if ($product->quantity < 0) {
                throw new InvalidArgumentException('Product quantity cannot be negative.');
            }

            $total += $product->unitPrice * $product->quantity;
        }

        $discountRate = $this->discountService->getDiscountRate($discountCode);
        $discountAmount = $total * $discountRate;

        return $total - $discountAmount;
    }
}
