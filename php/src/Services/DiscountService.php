<?php

declare(strict_types=1);

namespace ProductCartProject\Services;

use ProductCartProject\Interfaces\IDiscountService;

class DiscountService implements IDiscountService
{
    public function getDiscountRate(string $code): float
    {
        if ($code === 'WELCOME10') {
            return 0.10;
        }

        if ($code === 'VIP20') {
            return 0.20;
        }

        return 0.0;
    }
}
