<?php

declare(strict_types=1);

namespace GildedRose\Strategies;

use GildedRose\Item;

final class LegendaryStrategy extends BaseStrategy
{
    public function getDegradation(Item $item): ?int
    {
        return null;
    }
}
