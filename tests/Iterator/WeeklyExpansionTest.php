<?php

declare(strict_types=1);

namespace Fr3on\Recur\Tests\Iterator;

use PHPUnit\Framework\TestCase;
use Fr3on\Recur\Recur;
use Fr3on\Recur\Rule\Weekday;
use DateTimeImmutable;

class WeeklyExpansionTest extends TestCase
{
    public function testWeeklyOnWorkDays(): void
    {
        $start = new DateTimeImmutable('2026-04-13 10:00:00'); // Monday
        $occurrences = Recur::weekly()
            ->starting($start)
            ->on(Weekday::MO, Weekday::WE, Weekday::FR)
            ->count(6)
            ->take(6);

        $this->assertCount(6, $occurrences);
        $this->assertEquals('2026-04-13 10:00:00', $occurrences[0]->format('Y-m-d H:i:s')); // Mon
        $this->assertEquals('2026-04-15 10:00:00', $occurrences[1]->format('Y-m-d H:i:s')); // Wed
        $this->assertEquals('2026-04-17 10:00:00', $occurrences[2]->format('Y-m-d H:i:s')); // Fri
        $this->assertEquals('2026-04-20 10:00:00', $occurrences[3]->format('Y-m-d H:i:s')); // Mon
        $this->assertEquals('2026-04-22 10:00:00', $occurrences[4]->format('Y-m-d H:i:s')); // Wed
        $this->assertEquals('2026-04-24 10:00:00', $occurrences[5]->format('Y-m-d H:i:s')); // Fri
    }
}
