<?php

declare(strict_types=1);

namespace Fr3on\Recur\Tests\Iterator;

use PHPUnit\Framework\TestCase;
use Fr3on\Recur\Recur;
use Fr3on\Recur\Rule\Weekday;
use DateTimeImmutable;

class MonthlyByDayTest extends TestCase
{
    public function testMonthlyOnSecondMonday(): void
    {
        $start = new DateTimeImmutable('2026-04-01 10:00:00');
        $occurrences = Recur::monthly()
            ->starting($start)
            ->on(Weekday::MO->nth(2)) // 2MO
            ->count(3)
            ->take(3);

        $this->assertCount(3, $occurrences);
        // April 2026: 1st is Wed, 2nd Mon is April 13
        $this->assertEquals('2026-04-13 10:00:00', $occurrences[0]->format('Y-m-d H:i:s'));
        // May 2026: 1st is Fri, 2nd Mon is May 11
        $this->assertEquals('2026-05-11 10:00:00', $occurrences[1]->format('Y-m-d H:i:s'));
        // June 2026: 1st is Mon, 2nd Mon is June 8
        $this->assertEquals('2026-06-08 10:00:00', $occurrences[2]->format('Y-m-d H:i:s'));
    }

    public function testMonthlyOnLastFriday(): void
    {
        $start = new DateTimeImmutable('2026-04-01 10:00:00');
        $occurrences = Recur::monthly()
            ->starting($start)
            ->on(Weekday::FR->nth(-1)) // -1FR
            ->count(2)
            ->take(2);

        $this->assertCount(2, $occurrences);
        // April 2026: Last Fri is April 24
        $this->assertEquals('2026-04-24 10:00:00', $occurrences[0]->format('Y-m-d H:i:s'));
        // May 2026: Last Fri is May 29
        $this->assertEquals('2026-05-29 10:00:00', $occurrences[1]->format('Y-m-d H:i:s'));
    }
}
