<?php

declare(strict_types=1);

namespace GildedRose;

final class AgedBrieUpdater extends BaseItemUpdater
{
    public function update(Item $item): void
    {
        $this->increaseQuality($item);
        $this->ageOneDay($item);

        if ($item->sellIn < 0) {
            $this->increaseQuality($item);
        }
    }
}
