<?php

declare(strict_types=1);

namespace Tests;

use ApprovalTests\Approvals;
use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

final class ApprovalTest extends TestCase
{
    public function testGoldenMasterHistoricalBehavior(): void
    {
        Approvals::verifyString($this->runFixture(
            $this->historicalItems(),
            30
        ));
    }

    public function testGoldenMasterCurrentConjuredBehavior(): void
    {
        // Conjured items are characterized separately because the kata
        // explicitly states their current behavior is not correct yet.
        Approvals::verifyString($this->runFixture(
            [new Item('Conjured Mana Cake', 3, 6), new Item('Conjured Mana Cake', 0, 6), new Item('Conjured Mana Cake', 5, 50), new Item('Conjured Mana Cake', -1, 3)],
            10
        ));
    }

    /**
     * @return Item[]
     */
    private function historicalItems(): array
    {
        return [
            new Item('+5 Dexterity Vest', 10, 20),
            new Item('Aged Brie', 2, 0),
            new Item('Elixir of the Mongoose', 5, 7),
            new Item('Sulfuras, Hand of Ragnaros', 0, 80),
            new Item('Sulfuras, Hand of Ragnaros', -1, 80),
            new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20),
            new Item('Backstage passes to a TAFKAL80ETC concert', 10, 49),
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49),
            new Item('Backstage passes to a TAFKAL80ETC concert', 1, 20),
            new Item('Backstage passes to a TAFKAL80ETC concert', 0, 20),
            new Item('Aged Brie', -1, 40),
            new Item('Normal item near zero', 1, 1),
            new Item('Normal expired', 0, 10),
            new Item('Quality capped item', 3, 50),
        ];
    }

    /**
     * @param Item[] $items
     */
    private function runFixture(array $items, int $days): string
    {
        $gildedRose = new GildedRose($items);
        $output = '';

        for ($day = 0; $day <= $days; $day++) {
            $output .= "-------- day {$day} --------\n";
            $output .= "name, sellIn, quality\n";
            foreach ($items as $item) {
                $output .= $item . "\n";
            }
            $output .= "\n";

            if ($day < $days) {
                $gildedRose->updateQuality();
            }
        }

        return $output;
    }
}
