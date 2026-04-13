<?php

declare(strict_types=1);

namespace Fr3on\Recur\Tests;

use PHPUnit\Framework\TestCase;
use Fr3on\Recur\Recur;
use DateTimeImmutable;

class RfcComplianceTest extends TestCase
{
    /**
     * RFC 5545 - 3.8.5.3: Daily for 10 occurrences
     */
    public function testDailyFor10(): void
    {
        $start = new DateTimeImmutable('1997-09-02 09:00:00');
        $occurrences = Recur::fromRrule("FREQ=DAILY;COUNT=10", $start)->take(10);
        
        $this->assertCount(10, $occurrences);
        $this->assertEquals('1997-09-02 09:00:00', $occurrences[0]->format('Y-m-d H:i:s'));
        $this->assertEquals('1997-09-11 09:00:00', $occurrences[9]->format('Y-m-d H:i:s'));
    }

    /**
     * RFC 5545 - 3.8.5.3: Weekly on Tuesday and Thursday for 8 occurrences
     */
    public function testWeeklyTueThu(): void
    {
        $start = new DateTimeImmutable('1997-09-02 09:00:00'); // A Tuesday
        $occurrences = Recur::fromRrule("FREQ=WEEKLY;INTERVAL=2;BYDAY=TU,TH;COUNT=8", $start)->take(8);
        
        $this->assertCount(8, $occurrences);
        $this->assertEquals('1997-09-02 09:00:00', $occurrences[0]->format('Y-m-d H:i:s')); // Tue
        $this->assertEquals('1997-09-04 09:00:00', $occurrences[1]->format('Y-m-d H:i:s')); // Thu
        $this->assertEquals('1997-09-16 09:00:00', $occurrences[2]->format('Y-m-d H:i:s')); // Tue (+2 weeks)
        $this->assertEquals('1997-09-18 09:00:00', $occurrences[3]->format('Y-m-d H:i:s')); // Thu
    }

    /**
     * RFC 5545 - 3.8.5.3: Monthly on the 1st and last day for 10 occurrences
     */
    public function testMonthlyFirstAndLast(): void
    {
        $start = new DateTimeImmutable('1997-09-01 09:00:00');
        $occurrences = Recur::fromRrule("FREQ=MONTHLY;BYMONTHDAY=1,-1;COUNT=4", $start)->take(4);
        
        $this->assertCount(4, $occurrences);
        $this->assertEquals('1997-09-01 09:00:00', $occurrences[0]->format('Y-m-d H:i:s'));
        $this->assertEquals('1997-09-30 09:00:00', $occurrences[1]->format('Y-m-d H:i:s'));
        $this->assertEquals('1997-10-01 09:00:00', $occurrences[2]->format('Y-m-d H:i:s'));
        $this->assertEquals('1997-10-31 09:00:00', $occurrences[3]->format('Y-m-d H:i:s'));
    }
}
