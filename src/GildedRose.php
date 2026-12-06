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
    private const BACKSTAGE_DOUBLE_INCREASE_THRESHOLD = 11;
    private const BACKSTAGE_TRIPLE_INCREASE_THRESHOLD = 6;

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
        if ($item->name === self::SULFURAS) {
           return;
        }                                  
    
        $this->updateQualityForTheDay($item);
        $item->sellIn = $item->sellIn - 1;  

            if ($this->isExpired($item)) {
                if ($item->name !== self::AGED_BRIE) {
                    if ($item->name !== self::BACKSTAGE_PASSES) {
                        if ($item->name !== self::SULFURAS) {
                            $this->decreaseQuality($item);
                        }
                    } else {
                        $item->quality = self::MIN_QUALITY;
                    }
                } else {
                    $this->increaseQuality($item);
            }
        }
    }

    private function updateQualityForTheDay(Item $item): void
    {
        if ($item->name !== self::AGED_BRIE and $item->name !== self::BACKSTAGE_PASSES) {
            if ($item->name !== self::SULFURAS) {
                $this->decreaseQuality($item);
            }
        } else {
            if ($item->quality < self::MAX_QUALITY) {
                $item->quality = $item->quality + 1;
                if ($item->name === self::BACKSTAGE_PASSES) {
                    if ($item->sellIn < self::BACKSTAGE_DOUBLE_INCREASE_THRESHOLD) {
                        $this->increaseQuality($item);
                    }
                    if ($item->sellIn < self::BACKSTAGE_TRIPLE_INCREASE_THRESHOLD) {
                        $this->increaseQuality($item);
                    }
                }
            }
        }
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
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
