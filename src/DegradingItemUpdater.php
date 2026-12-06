<?php

declare(strict_types=1);

namespace GildedRose;

final class DegradingItemUpdater extends BaseItemUpdater
{
    public function __construct(
        private int $speed
    ) {
    }

    public function update(Item $item): void
    {
        $this->degrade($item);
        $this->ageOneDay($item);

        if ($item->sellIn < 0) {
            $this->degrade($item);
        }
    }

    private function degrade(Item $item): void
    {
        for ($i = 0; $i < $this->speed; $i++) {
            $this->decreaseQuality($item);
        }
    }
}