<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Concerns\ProvidesStrategy;
use GildedRose\Concerns\DegradationStrategy;
use GildedRose\Strategies\AgedBrieStrategy;
use GildedRose\Strategies\BackstagePassStrategy;
use GildedRose\Strategies\ConjuredStrategy;
use GildedRose\Strategies\LegendaryStrategy;
use GildedRose\Strategies\NormalItemStrategy;

final class Inventory implements ProvidesStrategy
{
    /**
     * Special Cases
     */
    public const AGED_BRIE = 'Aged Brie';
    public const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    public const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    public const CONJURED_PREFIX = 'Conjured';

    public function getStrategy(Item $item): DegradationStrategy
    {
        $legendaryItems = [
            self::SULFURAS,
        ];

        return match (true) {
            $item->name == self::AGED_BRIE => new AgedBrieStrategy,
            $item->name == self::BACKSTAGE_PASSES => new BackstagePassStrategy,
            in_array($item->name, $legendaryItems) => new LegendaryStrategy,
            str_starts_with($item->name, self::CONJURED_PREFIX) => new ConjuredStrategy,
            default => new NormalItemStrategy
        };
    }
}
