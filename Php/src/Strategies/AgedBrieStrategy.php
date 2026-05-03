<?php

declare(strict_types=1);

namespace GildedRose\Strategies;

use GildedRose\Item;

final class AgedBrieStrategy extends BaseStrategy
{
    public function getDegradation(Item $item): ?int
    {
        return $this->getBaseRate($item) * -1;
    }
}
