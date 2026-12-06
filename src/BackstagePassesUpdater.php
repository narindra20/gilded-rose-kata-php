<?php

declare(strict_types=1);

namespace GildedRose;

final class BackstagePassesUpdater extends BaseItemUpdater
{
    private const BACKSTAGE_DOUBLE_INCREASE_THRESHOLD = 11;

    private const BACKSTAGE_TRIPLE_INCREASE_THRESHOLD = 6;

    public function update(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn < self::BACKSTAGE_DOUBLE_INCREASE_THRESHOLD) {
            $this->increaseQuality($item);
        }
        if ($item->sellIn < self::BACKSTAGE_TRIPLE_INCREASE_THRESHOLD) {
            $this->increaseQuality($item);
        }

        $this->ageOneDay($item);

        if ($item->sellIn < 0) {
            $item->quality = self::MIN_QUALITY;
        }
    }
}