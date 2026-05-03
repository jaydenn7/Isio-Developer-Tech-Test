<?php

declare(strict_types=1);

namespace GildedRose\Concerns;

use GildedRose\Item;

interface UpdatesItems
{
    public function updateItem(Item $item, int $degradation): void;
}
