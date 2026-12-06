<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemUpdaterFactory
{
    private const AGED_BRIE_NAME = 'Aged Brie';

    private const SULFURAS_NAME = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE_PASS_NAME = 'Backstage passes to a TAFKAL80ETC concert';

    private const CONJURED_ITEM_NAME_PREFIX = 'Conjured';

    /**
     * @var array<string, ItemUpdater>
     */
    private array $updatersByItemName;

    private ItemUpdater $defaultUpdater;

    private ItemUpdater $conjuredUpdater;

    public function __construct()
    {
        $this->defaultUpdater = new DegradingItemUpdater();
        $this->conjuredUpdater = new DegradingItemUpdater(2);
        $this->updatersByItemName = [
            self::AGED_BRIE_NAME => new AgedBrieUpdater(),
            self::SULFURAS_NAME => new SulfurasUpdater(),
            self::BACKSTAGE_PASS_NAME => new BackstagePassUpdater(),
        ];
    }

    public function updaterFor(Item $item): ItemUpdater
    {
        $itemName = $item->name;

        if (isset($this->updatersByItemName[$itemName])) {
            return $this->updatersByItemName[$itemName];
        }

        if (str_starts_with($itemName, self::CONJURED_ITEM_NAME_PREFIX)) {
            return $this->conjuredUpdater;
        }

        return $this->defaultUpdater;
    }
}
