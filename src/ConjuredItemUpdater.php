<?php

declare(strict_types=1);

namespace GildedRose;

final class ConjuredItemUpdater implements ItemUpdater
{
    private const MIN_QUALITY = 0;

    public function update(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseQuality($item);
        $item->sellIn = $item->sellIn - 1;

        if ($item->sellIn < 0) {
            $this->decreaseQuality($item);
            $this->decreaseQuality($item);
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = $item->quality - 1;
        }
    }
}
