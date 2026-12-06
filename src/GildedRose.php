<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const CONJURED = 'Conjured Mana Cake';

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        $this->updaterFor($item)->update($item);
    }

    private function updaterFor(Item $item): ItemUpdater
    {
        if ($item->name === self::SULFURAS) {
            return new SulfurasUpdater();
        }

        if ($item->name === self::AGED_BRIE) {
            return new AgedBrieUpdater();
        }

        if ($item->name === self::BACKSTAGE_PASSES) {
            return new BackstagePassesUpdater();
        }

        if ($item->name === self::CONJURED) {
            return new DegradingItemUpdater(2);
        }

        return new DegradingItemUpdater(1);
    }
}
