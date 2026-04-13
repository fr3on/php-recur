<?php

declare(strict_types=1);

namespace Fr3on\Recur\Tests\Iterator;

use PHPUnit\Framework\TestCase;
use Fr3on\Recur\Recur;
use DateTimeImmutable;

class MonthlyExpansionTest extends TestCase
{
    public function testMonthlyOnSpecificDays(): void
    {
        $start = new DateTimeImmutable('2026-04-01 10:00:00');
        $occurrences = Recur::monthly()
            ->starting($start)
            ->onDaysOfMonth(1, 15, -1)
            ->count(6)
            ->take(6);

        $this->assertCount(6, $occurrences);
        $this->assertEquals('2026-04-01 10:00:00', $occurrences[0]->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-04-15 10:00:00', $occurrences[1]->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-04-30 10:00:00', $occurrences[2]->format('Y-m-d H:i:s')); // Last day of April
        $this->assertEquals('2026-05-01 10:00:00', $occurrences[3]->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-05-15 10:00:00', $occurrences[4]->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-05-31 10:00:00', $occurrences[5]->format('Y-m-d H:i:s')); // Last day of May
    }
}
