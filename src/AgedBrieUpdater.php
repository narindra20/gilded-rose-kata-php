<?php

declare(strict_types=1);

namespace GildedRose;

final class AgedBrieUpdater implements ItemUpdater
{
    private const MAX_QUALITY = 50;

    public function update(Item $item): void
    {
        $this->increaseQuality($item);
        $item->sellIn = $item->sellIn - 1;

        if ($item->sellIn < 0) {
            $this->increaseQuality($item);
        }
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
    }
}
