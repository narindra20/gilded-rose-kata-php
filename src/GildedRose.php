<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        $factory = new ItemUpdaterFactory();

        foreach ($this->items as $item) {
            $factory->updaterFor($item)->update($item);
        }
    }
}
