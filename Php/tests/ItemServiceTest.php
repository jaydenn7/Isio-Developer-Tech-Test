<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\Item;
use GildedRose\Services\ItemService;
use PHPUnit\Framework\TestCase;

class ItemServiceTest extends TestCase
{
    private ItemService $service;

    protected function setUp(): void
    {
        $this->service = new ItemService;
    }

    public function testDecreasesQualityByRate(): void
    {
        $item = new Item('Normal Item', 5, 10);
        $this->service->updateItem($item, -1);
        $this->assertSame(9, $item->quality);
    }

    public function testIncreasesQualityByRate(): void
    {
        $item = new Item('Normal Item', 5, 10);
        $this->service->updateItem($item, +2);
        $this->assertSame(12, $item->quality);
    }

    public function testQualityClampedAtMax(): void
    {
        $item = new Item('Normal Item', 5, 39);
        $this->service->updateItem($item, +5);
        $this->assertSame(40, $item->quality);
    }

    public function testQualityClampedAtMin(): void
    {
        $item = new Item('Normal Item', 5, 1);
        $this->service->updateItem($item, -5);
        $this->assertSame(0, $item->quality);
    }

    public function testSellInDecrementsOnEveryCall(): void
    {
        $item = new Item('Normal Item', 3, 10);
        $this->service->updateItem($item, -1);
        $this->assertSame(2, $item->sellIn);
        $this->service->updateItem($item, -1);
        $this->assertSame(1, $item->sellIn);
    }
}
