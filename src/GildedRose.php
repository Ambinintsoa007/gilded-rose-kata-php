<?php

declare(strict_types=1);

namespace GildedRose;

use InvalidArgumentException;

final class GildedRose
{
    private ItemUpdaterFactory $itemUpdaterFactory;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
        $this->itemUpdaterFactory = new ItemUpdaterFactory();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            if (! $item instanceof Item) {
                throw new InvalidArgumentException('All inventory entries must be instances of ' . Item::class . '.');
            }

            $this->itemUpdaterFactory->updaterFor($item)->update($item);
        }
    }
}
