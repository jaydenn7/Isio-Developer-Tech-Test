<?php

declare(strict_types=1);

namespace GildedRose\Strategies;

use GildedRose\Concerns\DegradationStrategy;
use GildedRose\Item;

abstract class BaseStrategy implements DegradationStrategy
{
    public const BASE_RATE = -1;

    protected function isPastSellByDate(Item $item): bool
    {
        return $item->sellIn <= 0;
    }

    protected function getBaseRate(Item $item): int
    {
        if ($this->isPastSellByDate($item)) {
            return static::BASE_RATE * 2;
        }

        return static::BASE_RATE;
    }
}