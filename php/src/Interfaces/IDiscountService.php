<?php

declare(strict_types=1);

namespace ProductCartProject\Interfaces;

interface IDiscountService
{
    public function getDiscountRate(string $code): float;
}
