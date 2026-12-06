<?php

declare(strict_types=1);

namespace GildedRose;

final class SulfurasUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        // Legendary item: sellIn and quality never change.
    }
}
