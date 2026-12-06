<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemUpdaterFactory
{
    private const AGED_BRIE_NAME = 'Aged Brie';

    private const SULFURAS_NAME = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE_PASS_NAME = 'Backstage passes to a TAFKAL80ETC concert';

    /**
     * @var array<string, ItemUpdater>
     */
    private array $updatersByItemName;

    private ItemUpdater $defaultUpdater;

    public function __construct()
    {
        $this->defaultUpdater = new DegradingItemUpdater();
        $this->updatersByItemName = [
            self::AGED_BRIE_NAME => new AgedBrieUpdater(),
            self::SULFURAS_NAME => new SulfurasUpdater(),
            self::BACKSTAGE_PASS_NAME => new BackstagePassUpdater(),
        ];
    }

    public function updaterFor(Item $item): ItemUpdater
    {
        return $this->updatersByItemName[$item->name] ?? $this->defaultUpdater;
    }
}
