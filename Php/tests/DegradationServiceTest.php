<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\Services\DegradationService;
use GildedRose\Inventory;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class DegradationServiceTest extends TestCase
{
    private DegradationService $service;

    protected function setUp(): void
    {
        $this->service = new DegradationService(new Inventory);
    }

    public function testNormalItemRateBeforeSellDate(): void
    {
        $this->assertSame(-1, $this->service->calculateDegradation(new Item('Normal Item', 5, 10)));
    }

    public function testNormalItemRateDoubledAfterSellDate(): void
    {
        $this->assertSame(-2, $this->service->calculateDegradation(new Item('Normal Item', 0, 10)));
    }

    public function testAgedBrieRateIsPositive(): void
    {
        $this->assertSame(1, $this->service->calculateDegradation(new Item(Inventory::AGED_BRIE, 5, 10)));
    }

    public function testAgedBrieRateDoubledAfterSellDate(): void
    {
        $this->assertSame(2, $this->service->calculateDegradation(new Item(Inventory::AGED_BRIE, 0, 10)));
    }

    public function testSulfurasRateIsNull(): void
    {
        $this->assertNull($this->service->calculateDegradation(new Item(Inventory::SULFURAS, 5, 80)));
    }

    public function testConjuredRateIsDoubleNormal(): void
    {
        $this->assertSame(-2, $this->service->calculateDegradation(new Item('Conjured Mana Cake', 5, 10)));
    }
}
