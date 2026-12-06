<?php

declare(strict_types=1);

namespace GildedRose;

abstract class BaseItemUpdater implements ItemUpdater
{
    protected const MIN_QUALITY = 0;

    protected const MAX_QUALITY = 50;

    protected const SELL_IN_STEP = 1;

    public function update(Item $item): void
    {
        $this->updateQualityForTheDay($item);
        $this->updateSellInForTheDay($item);

        if ($this->isExpired($item)) {
            $this->updateQualityOnceExpired($item);
        }
    }

    abstract protected function updateQualityForTheDay(Item $item): void;

    protected function updateQualityOnceExpired(Item $item): void
    {
    }

    protected function updateSellInForTheDay(Item $item): void
    {
        $item->sellIn -= self::SELL_IN_STEP;
    }

    protected function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }

    protected function increaseQuality(Item $item, int $amount = 1): void
    {
        $item->quality = min(self::MAX_QUALITY, $item->quality + $amount);
    }

    protected function decreaseQuality(Item $item, int $amount = 1): void
    {
        $item->quality = max(self::MIN_QUALITY, $item->quality - $amount);
    }
}
