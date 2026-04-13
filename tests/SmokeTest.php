<?php

declare(strict_types=1);

namespace Fr3on\Recur\Tests;

use PHPUnit\Framework\TestCase;
use Fr3on\Recur\Recur;
use DateTimeImmutable;

class SmokeTest extends TestCase
{
    public function testDailyRecurrence(): void
    {
        $start = new DateTimeImmutable('2026-04-13 10:00:00');
        $occurrences = Recur::daily()
            ->starting($start)
            ->count(3)
            ->take(3);

        $this->assertCount(3, $occurrences);
        $this->assertEquals('2026-04-13 10:00:00', $occurrences[0]->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-04-14 10:00:00', $occurrences[1]->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-04-15 10:00:00', $occurrences[2]->format('Y-m-d H:i:s'));
    }

    public function testWeeklyRecurrence(): void
    {
        $start = new DateTimeImmutable('2026-04-13 10:00:00'); // A Monday
        $occurrences = Recur::weekly()
            ->starting($start)
            ->interval(2)
            ->take(2);

        $this->assertCount(2, $occurrences);
        $this->assertEquals('2026-04-13 10:00:00', $occurrences[0]->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-04-27 10:00:00', $occurrences[1]->format('Y-m-d H:i:s'));
    }
}
