<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const MIN_QUALITY = 0;

    private const MAX_QUALITY = 50;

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
        $updater = $this->updaterFor($item);
        if ($updater !== null) {
            $updater->update($item);

            return;
        }

        $this->updateQualityForTheDay($item);
        $item->sellIn = $item->sellIn - 1;

        if ($this->isExpired($item)) {
            $this->updateQualityForExpiredItem($item);
        }
    }

    private function updaterFor(Item $item): ?ItemUpdater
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

        return null;
    }

    private function updateQualityForTheDay(Item $item): void
    {
        $this->decreaseQuality($item);
    }

    private function updateQualityForExpiredItem(Item $item): void
    {
        $this->decreaseQuality($item);
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = $item->quality - 1;
        }
    }

    private function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }
}
