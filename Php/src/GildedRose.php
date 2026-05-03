<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Concerns\CalculatesDegradation;
use GildedRose\Concerns\UpdatesItems;

final class GildedRose
{
    /** @param Item[] $items */
    public function __construct(
        private array $items,
        private CalculatesDegradation $calculatesDegradation,
        private UpdatesItems $updatesItems,
    ) {}

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $degradation = $this->calculatesDegradation->calculateDegradation($item);

            if ($degradation !== null) {
                $this->updatesItems->updateItem($item, $degradation);
            }
        }
    }
}
