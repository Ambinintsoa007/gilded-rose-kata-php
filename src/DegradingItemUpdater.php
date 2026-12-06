<?php

declare(strict_types=1);

namespace GildedRose;

final class DegradingItemUpdater extends BaseItemUpdater
{
    public function __construct(
        private int $dailyDegradationRate = 1
    ) {
    }

    protected function updateQualityForTheDay(Item $item): void
    {
        $this->decreaseQuality($item, $this->dailyDegradationRate);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->decreaseQuality($item, $this->dailyDegradationRate);
    }
}
