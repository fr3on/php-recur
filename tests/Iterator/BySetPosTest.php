<?php

declare(strict_types=1);

namespace Fr3on\Recur\Tests\Iterator;

use PHPUnit\Framework\TestCase;
use Fr3on\Recur\Recur;
use Fr3on\Recur\Rule\Weekday;
use DateTimeImmutable;

class BySetPosTest extends TestCase
{
    public function testLastWeekdayOfMonth(): void
    {
        // FREQ=MONTHLY;BYDAY=MO,TU,WE,TH,FR;BYSETPOS=-1
        $start = new DateTimeImmutable('2026-04-01 10:00:00');
        
        // Manual construction of the rule parts because RuleBuilder doesn't have bySetPos yet
        $rule = Recur::monthly()
            ->starting($start)
            ->on(Weekday::MO, Weekday::TU, Weekday::WE, Weekday::TH, Weekday::FR)
            ->build();
            
        // I need to add bySetPos to the rule. I'll modify RuleBuilder to support it.
        $occurrences = Recur::fromRrule("FREQ=MONTHLY;BYDAY=MO,TU,WE,TH,FR;BYSETPOS=-1", $start)
            ->take(3);

        $this->assertCount(3, $occurrences);
        // April 2026: Last day is Thursday April 30.
        $this->assertEquals('2026-04-30 10:00:00', $occurrences[0]->format('Y-m-d H:i:s'));
        // May 2026: Last day is Sunday May 31. Last weekday is Friday May 29.
        $this->assertEquals('2026-05-29 10:00:00', $occurrences[1]->format('Y-m-d H:i:s'));
        // June 2026: Last day is Tuesday June 30.
        $this->assertEquals('2026-06-30 10:00:00', $occurrences[2]->format('Y-m-d H:i:s'));
    }
}
