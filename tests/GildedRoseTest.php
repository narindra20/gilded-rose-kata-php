<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private const NORMAL = '+5 Dexterity Vest';

    private const BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';

    private const CONJURED = 'Conjured Mana Cake';

    public function testNormalItemLosesOneQualityBeforeExpiry(): void
    {
        $item = $this->updateOnce(self::NORMAL, 10, 20);

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(19, $item->quality);
    }

    public function testNormalItemLosesTwoQualityOnceExpired(): void
    {
        $item = $this->updateOnce(self::NORMAL, 0, 20);

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(18, $item->quality);
    }

    public function testNormalItemQualityIsNeverNegative(): void
    {
        $this->assertSame(0, $this->updateOnce(self::NORMAL, 10, 0)->quality);
        $this->assertSame(0, $this->updateOnce(self::NORMAL, 0, 1)->quality);
    }

    public function testBrieGainsOneQualityBeforeExpiry(): void
    {
        $this->assertSame(21, $this->updateOnce(self::BRIE, 10, 20)->quality);
    }

    public function testBrieGainsTwoQualityOnceExpired(): void
    {
        $this->assertSame(22, $this->updateOnce(self::BRIE, 0, 20)->quality);
    }

    public function testBrieQualityNeverExceedsFifty(): void
    {
        $this->assertSame(50, $this->updateOnce(self::BRIE, 10, 50)->quality);
        $this->assertSame(50, $this->updateOnce(self::BRIE, 0, 49)->quality);
    }

    public function testExpiredBrieReachesFiftyButNeverMore(): void
    {
        $this->assertSame(50, $this->updateOnce(self::BRIE, 0, 48)->quality);
    }

    public function testSulfurasNeverChanges(): void
    {
        $item = $this->updateOnce(self::SULFURAS, 10, 80);

        $this->assertSame(10, $item->sellIn);
        $this->assertSame(80, $item->quality);
    }

    public function testBackstageGainsOneWithMoreThanTenDays(): void
    {
        $this->assertSame(21, $this->updateOnce(self::BACKSTAGE, 11, 20)->quality);
    }

    public function testBackstageGainsTwoBetweenTenAndSixDays(): void
    {
        $this->assertSame(22, $this->updateOnce(self::BACKSTAGE, 10, 20)->quality);
        $this->assertSame(22, $this->updateOnce(self::BACKSTAGE, 6, 20)->quality);
    }

    public function testBackstageGainsThreeBetweenFiveAndOneDays(): void
    {
        $this->assertSame(23, $this->updateOnce(self::BACKSTAGE, 5, 20)->quality);
        $this->assertSame(23, $this->updateOnce(self::BACKSTAGE, 1, 20)->quality);
    }

    public function testBackstageIsWorthlessAfterTheConcert(): void
    {
        $this->assertSame(0, $this->updateOnce(self::BACKSTAGE, 0, 20)->quality);
    }

    public function testBackstageQualityNeverExceedsFifty(): void
    {
        $this->assertSame(50, $this->updateOnce(self::BACKSTAGE, 5, 49)->quality);
        $this->assertSame(50, $this->updateOnce(self::BACKSTAGE, 10, 49)->quality);
    }

    public function testConjuredLosesTwoQualityBeforeExpiry(): void
    {
        $this->assertSame(18, $this->updateOnce(self::CONJURED, 10, 20)->quality);
    }

    public function testConjuredLosesFourQualityOnceExpired(): void
    {
        $this->assertSame(16, $this->updateOnce(self::CONJURED, 0, 20)->quality);
    }

    public function testConjuredQualityIsNeverNegative(): void
    {
        $this->assertSame(0, $this->updateOnce(self::CONJURED, 10, 0)->quality);
        $this->assertSame(0, $this->updateOnce(self::CONJURED, 0, 3)->quality);
    }

    public function testConjuredWithOneQualityLeftDropsToZero(): void
    {
        $this->assertSame(0, $this->updateOnce(self::CONJURED, 10, 1)->quality);
    }

    public function testNullItemIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new GildedRose([null]);
    }

    public function testItemWithoutNameIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new GildedRose([new Item('', 10, 20)]);
    }

    private function updateOnce(string $name, int $sellIn, int $quality): Item
    {
        $items = [new Item($name, $sellIn, $quality)];
        (new GildedRose($items))->updateQuality();

        return $items[0];
    }
}
