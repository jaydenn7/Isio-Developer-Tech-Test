<?php

declare(strict_types=1);

namespace GildedRose\Concerns;

use GildedRose\Item;

interface DegradationStrategy
{
    public function getDegradation(Item $item): ?int;
}