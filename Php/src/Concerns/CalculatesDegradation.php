<?php

declare(strict_types=1);

namespace GildedRose\Concerns;

use GildedRose\Item;

interface CalculatesDegradation
{
    public function calculateDegradation(Item $item): ?int;
}
