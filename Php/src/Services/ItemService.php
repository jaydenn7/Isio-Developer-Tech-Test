<?php

declare(strict_types=1);

namespace GildedRose\Services;

use GildedRose\Concerns\UpdatesItems;
use GildedRose\Item;
use GildedRose\Support\Quality;

final class ItemService implements UpdatesItems
{
    public function updateItem(Item $item, int $degradation): void
    {
        $item->quality = max(Quality::MIN, min($item->quality + $degradation, Quality::MAX));

        $item->sellIn--;
    }
}
