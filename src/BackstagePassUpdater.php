<?php

declare(strict_types=1);

namespace GildedRose;

final class BackstagePassUpdater extends BaseItemUpdater
{
    private const TEN_DAYS_OR_LESS_THRESHOLD = 10;

    private const FIVE_DAYS_OR_LESS_THRESHOLD = 5;

    private const QUALITY_AFTER_CONCERT = 0;

    protected function updateQualityForTheDay(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn <= self::TEN_DAYS_OR_LESS_THRESHOLD) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn <= self::FIVE_DAYS_OR_LESS_THRESHOLD) {
            $this->increaseQuality($item);
        }
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $item->quality = self::QUALITY_AFTER_CONCERT;
    }
}
