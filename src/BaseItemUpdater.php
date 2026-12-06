<?php

declare(strict_types=1);

namespace GildedRose;

abstract class BaseItemUpdater implements ItemUpdater
{
    protected const MIN_QUALITY = 0;

    protected const MAX_QUALITY = 50;

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
    }

    protected function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = $item->quality - 1;
        }
    }

    protected function ageOneDay(Item $item): void
    {
        $item->sellIn = $item->sellIn - 1;
    }
}
