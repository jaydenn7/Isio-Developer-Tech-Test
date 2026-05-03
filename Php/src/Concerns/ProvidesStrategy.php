<?php

declare(strict_types=1);

namespace GildedRose\Concerns;

use GildedRose\Item;

interface ProvidesStrategy
{
    public function getStrategy(Item $item): DegradationStrategy;
}
