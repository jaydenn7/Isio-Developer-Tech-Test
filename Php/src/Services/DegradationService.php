<?php

declare(strict_types=1);

namespace GildedRose\Services;

use GildedRose\Concerns\CalculatesDegradation;
use GildedRose\Concerns\ProvidesStrategy;
use GildedRose\Item;

final class DegradationService implements CalculatesDegradation
{
    public function __construct(
        private ProvidesStrategy $providesStrategy,
    ) {}

    public function calculateDegradation(Item $item): ?int
    {
        $strategy = $this->providesStrategy->getStrategy($item);

        return $strategy->getDegradation($item);
    }
}
