<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

final class GildedRoseTest extends TestCase
{
    public function testNormalItemDegradesByOneBeforeSellDate(): void
    {
        $items = [new Item('Normal Item', 10, 20)];

        $this->updateItems($items);

        $this->assertSame(9, $items[0]->sellIn);
        $this->assertSame(19, $items[0]->quality);
    }

    public function testNormalItemDegradesTwiceAsFastAfterSellDate(): void
    {
        $items = [new Item('Normal Item', 0, 20)];

        $this->updateItems($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(18, $items[0]->quality);
    }

    public function testNormalItemQualityNeverBecomesNegative(): void
    {
        $items = [new Item('Normal Item', 5, 0)];

        $this->updateItems($items);

        $this->assertSame(4, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    public function testAgedBrieIncreasesInQuality(): void
    {
        $items = [new Item('Aged Brie', 2, 0)];

        $this->updateItems($items);

        $this->assertSame(1, $items[0]->sellIn);
        $this->assertSame(1, $items[0]->quality);
    }

    public function testAgedBrieIncreasesTwiceAsFastAfterSellDate(): void
    {
        $items = [new Item('Aged Brie', 0, 0)];

        $this->updateItems($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(2, $items[0]->quality);
    }

    public function testQualityNeverExceedsFifty(): void
    {
        $items = [new Item('Aged Brie', 5, 50)];

        $this->updateItems($items);

        $this->assertSame(4, $items[0]->sellIn);
        $this->assertSame(50, $items[0]->quality);
    }

    public function testSulfurasNeverChanges(): void
    {
        $items = [new Item('Sulfuras, Hand of Ragnaros', 0, 80)];

        $this->updateItems($items);

        $this->assertSame(0, $items[0]->sellIn);
        $this->assertSame(80, $items[0]->quality);
    }

    public function testSulfurasWithNegativeSellInNeverChanges(): void
    {
        $items = [new Item('Sulfuras, Hand of Ragnaros', -1, 80)];

        $this->updateItems($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(80, $items[0]->quality);
    }

    public function testBackstagePassesIncreaseByOneWhenMoreThanTenDaysLeft(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20)];

        $this->updateItems($items);

        $this->assertSame(14, $items[0]->sellIn);
        $this->assertSame(21, $items[0]->quality);
    }

    public function testBackstagePassesIncreaseByTwoWhenTenDaysOrLess(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 10, 20)];

        $this->updateItems($items);

        $this->assertSame(9, $items[0]->sellIn);
        $this->assertSame(22, $items[0]->quality);
    }

    public function testBackstagePassesIncreaseByThreeWhenFiveDaysOrLess(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 5, 20)];

        $this->updateItems($items);

        $this->assertSame(4, $items[0]->sellIn);
        $this->assertSame(23, $items[0]->quality);
    }

    public function testBackstagePassesDropToZeroAfterConcert(): void
    {
        $items = [new Item('Backstage passes to a TAFKAL80ETC concert', 0, 20)];

        $this->updateItems($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    public function testBackstagePassesQualityIsCappedAtFifty(): void
    {
        $items = [
            new Item('Backstage passes to a TAFKAL80ETC concert', 10, 49),
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49),
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 48),
        ];

        $this->updateItems($items);

        $this->assertSame(50, $items[0]->quality);
        $this->assertSame(50, $items[1]->quality);
        $this->assertSame(50, $items[2]->quality);
    }

    public function testMultipleItemsAreUpdatedInOneDay(): void
    {
        $items = [
            new Item('Normal Item', 5, 7),
            new Item('Aged Brie', 2, 0),
            new Item('Sulfuras, Hand of Ragnaros', 0, 80),
            new Item('Backstage passes to a TAFKAL80ETC concert', 11, 20),
        ];

        $this->updateItems($items);

        $this->assertSame('Normal Item, 4, 6', (string) $items[0]);
        $this->assertSame('Aged Brie, 1, 1', (string) $items[1]);
        $this->assertSame('Sulfuras, Hand of Ragnaros, 0, 80', (string) $items[2]);
        $this->assertSame('Backstage passes to a TAFKAL80ETC concert, 10, 21', (string) $items[3]);
    }

    public function testItemsEvolveOverSeveralDays(): void
    {
        $items = [
            new Item('Normal Item', 2, 5),
            new Item('Aged Brie', 1, 1),
            new Item('Backstage passes to a TAFKAL80ETC concert', 3, 10),
        ];

        $this->updateItems($items, 3);

        $this->assertSame('Normal Item, -1, 1', (string) $items[0]);
        $this->assertSame('Aged Brie, -2, 6', (string) $items[1]);
        $this->assertSame('Backstage passes to a TAFKAL80ETC concert, 0, 19', (string) $items[2]);
    }

    public function testConjuredItemsDegradeTwiceAsFastBeforeSellDate(): void
    {
        $items = [new Item('Conjured Mana Cake', 3, 6)];

        $this->updateItems($items);

        $this->assertSame(2, $items[0]->sellIn);
        $this->assertSame(4, $items[0]->quality);
    }

    public function testConjuredItemsDegradeFourTimesAsFastAfterSellDate(): void
    {
        $items = [new Item('Conjured Mana Cake', 0, 6)];

        $this->updateItems($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(2, $items[0]->quality);
    }

    public function testConjuredItemsQualityNeverBecomesNegative(): void
    {
        $items = [new Item('Conjured Mana Cake', 0, 3)];

        $this->updateItems($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    /**
     * @param Item[] $items
     */
    private function updateItems(array $items, int $days = 1): void
    {
        $gildedRose = new GildedRose($items);

        for ($day = 0; $day < $days; $day++) {
            $gildedRose->updateQuality();
        }
    }
}
