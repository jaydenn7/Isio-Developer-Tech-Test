<?php

declare(strict_types=1);

namespace GildedRose\Strategies;

use GildedRose\Item;
use GildedRose\Support\Quality;

final class BackstagePassStrategy extends BaseStrategy
{
    public function getDegradation(Item $item): ?int
    {
        if ($this->isPastSellByDate($item)) {
            return Quality::MIN - $item->quality;
        }

        if ($item->sellIn <= 2) {
            return +4;
        }

        if ($item->sellIn <= 7) {
            return +3;
        }

        return +1;
    }
}
