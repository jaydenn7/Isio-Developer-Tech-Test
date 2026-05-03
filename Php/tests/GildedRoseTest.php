<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\Services\DegradationService;
use GildedRose\GildedRose;
use GildedRose\Inventory;
use GildedRose\Item;
use GildedRose\Services\ItemService;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    // Normal items

    public function testNormalItemQualityDegradesByOneBeforeSellDate(): void
    {
        $item = $this->advance(new Item('Elixir of the Mongoose', 5, 10));
        $this->assertSame(4, $item->sellIn);
        $this->assertSame(9, $item->quality);
    }

    public function testNormalItemQualityDegradesTwiceAsFastAfterSellDate(): void
    {
        $item = $this->advance(new Item('Elixir of the Mongoose', 0, 10));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(8, $item->quality);
    }

    public function testNormalItemQualityNeverGoesNegative(): void
    {
        $this->assertSame(0, $this->advance(new Item('Elixir of the Mongoose', 5, 0))->quality);
        $this->assertSame(0, $this->advance(new Item('Elixir of the Mongoose', 0, 0))->quality);
    }

    public function testNormalItemDegradesToZeroOverTime(): void
    {
        $item = new Item('Elixir of the Mongoose', 5, 7);
        $gildedRose = $this->gildedRose([$item]);

        for ($i = 0; $i < 7; $i++) {
            $gildedRose->updateQuality();
        }

        $this->assertSame(0, $item->quality);
    }

    // Aged Brie

    public function testAgedBrieIncreasesInQualityBeforeSellDate(): void
    {
        $item = $this->advance(new Item(Inventory::AGED_BRIE, 5, 10));
        $this->assertSame(4, $item->sellIn);
        $this->assertSame(11, $item->quality);
    }

    public function testAgedBrieIncreasesInQualityTwiceAsFastAfterSellDate(): void
    {
        $item = $this->advance(new Item(Inventory::AGED_BRIE, 0, 10));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(12, $item->quality);
    }

    public function testAgedBrieQualityNeverExceedsMaximum(): void
    {
        $this->assertSame(40, $this->advance(new Item(Inventory::AGED_BRIE, 5, 40))->quality);
        $this->assertSame(40, $this->advance(new Item(Inventory::AGED_BRIE, 0, 40))->quality);
    }

    public function testAgedBrieIncreasesQualityFasterAfterCrossingSellDate(): void
    {
        $item = new Item(Inventory::AGED_BRIE, 2, 0);
        $gildedRose = $this->gildedRose([$item]);

        for ($i = 0; $i < 3; $i++) {
            $gildedRose->updateQuality();
        }

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(4, $item->quality);
    }

    // Sulfuras

    public function testSulfurasIsImmutable(): void
    {
        $item = $this->advance(new Item(Inventory::SULFURAS, 5, 80));
        $this->assertSame(5, $item->sellIn);
        $this->assertSame(80, $item->quality);
    }

    public function testSulfurasIsImmutableWhenPastSellDate(): void
    {
        $item = $this->advance(new Item(Inventory::SULFURAS, 0, 80));
        $this->assertSame(0, $item->sellIn);
        $this->assertSame(80, $item->quality);

        $item = $this->advance(new Item(Inventory::SULFURAS, -1, 80));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(80, $item->quality);
    }

    // Backstage passes

    /** @dataProvider backstagePassQualityProvider */
    public function testBackstagePassQuality(int $sellIn, int $startQuality, int $expectedQuality): void
    {
        $this->assertSame($expectedQuality, $this->advance(new Item(Inventory::BACKSTAGE_PASSES, $sellIn, $startQuality))->quality);
    }

    public static function backstagePassQualityProvider(): array
    {
        return [
            'more than 7 days: +1'       => [8,  20, 21],
            '7 days or less: +3'         => [7,  20, 23],
            '3 days: +3'                 => [3,  20, 23],
            '2 days or less: +4'         => [2,  20, 24],
            '1 day: +4'                  => [1,  20, 24],
            'after concert: drops to 0'  => [0,  20,  0],
            'capped near threshold'      => [7,  39, 40],
            'capped well before concert' => [10, 49, 40],
            'capped close to concert'    => [5,  49, 40],
        ];
    }

    public function testBackstagePassDropsToZeroTheDayAfterConcert(): void
    {
        $item = new Item(Inventory::BACKSTAGE_PASSES, 1, 20);
        $gildedRose = $this->gildedRose([$item]);

        $gildedRose->updateQuality();
        $gildedRose->updateQuality();

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }

    // Conjured items

    public function testConjuredItemQualityDegradesByTwoBeforeSellDate(): void
    {
        $item = $this->advance(new Item('Conjured Mana Cake', 5, 10));
        $this->assertSame(4, $item->sellIn);
        $this->assertSame(8, $item->quality);
    }

    public function testConjuredItemQualityDegradesByFourAfterSellDate(): void
    {
        $item = $this->advance(new Item('Conjured Mana Cake', 0, 10));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(6, $item->quality);
    }

    public function testConjuredItemQualityNeverGoesNegative(): void
    {
        $this->assertSame(0, $this->advance(new Item('Conjured Mana Cake', 5, 1))->quality);
        $this->assertSame(0, $this->advance(new Item('Conjured Mana Cake', 0, 0))->quality);
    }

    private function advance(Item $item): Item
    {
        $this->gildedRose([$item])->updateQuality();
        return $item;
    }

    private function gildedRose(array $items): GildedRose
    {
        return new GildedRose(
            $items,
            new DegradationService(new Inventory),
            new ItemService,
        );
    }
}
