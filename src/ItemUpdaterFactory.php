<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const CONJURED = 'Conjured Mana Cake';

    public function updaterFor(Item $item): ItemUpdater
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
