<?php

declare(strict_types=1);

namespace ProductCartProject\Services;

use ProductCartProject\Models\Product;

class InvoiceGenerator
{
    public function __construct(
        private readonly CartCalculator $cartCalculator
    ) {
    }

    /**
     * @param list<Product> $products
     */
    public function generateInvoice(array $products, string $discountCode, string $filePath): void
    {
        $total = $this->cartCalculator->calculateTotal($products, $discountCode);

        $lines = [
            'FACTURE',
            '-------',
        ];

        foreach ($products as $product) {
            $lines[] = sprintf(
                '%s - %d x %s €',
                $product->name,
                $product->quantity,
                $this->formatAmount($product->unitPrice)
            );
        }

        $lines[] = '-------';
        $lines[] = 'Code promo : ' . $discountCode;
        $lines[] = 'Total : ' . $this->formatAmount($total) . ' €';

        file_put_contents($filePath, implode(PHP_EOL, $lines) . PHP_EOL);
    }

    private function formatAmount(float $amount): string
    {
        $formatted = number_format($amount, 2, '.', '');
        $formatted = rtrim(rtrim($formatted, '0'), '.');

        return $formatted === '' ? '0' : $formatted;
    }
}
