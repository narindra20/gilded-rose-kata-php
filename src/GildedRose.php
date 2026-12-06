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
        foreach ($items as $item) {
            if (! $item instanceof Item) {
                throw new \InvalidArgumentException('Item must not be null');
            }

            if ($item->name === '') {
                throw new \InvalidArgumentException('Item must have a name');
            }
        }
    }

    public function updateQuality(): void
    {
        $factory = new ItemUpdaterFactory();

        foreach ($this->items as $item) {
            $factory->updaterFor($item)->update($item);
        }
    }
}
