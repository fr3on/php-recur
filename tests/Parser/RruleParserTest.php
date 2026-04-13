<?php

declare(strict_types=1);

namespace Fr3on\Recur\Tests\Parser;

use PHPUnit\Framework\TestCase;
use Fr3on\Recur\Parser\RruleParser;
use Fr3on\Recur\Rule\Frequency;
use DateTimeImmutable;

class RruleParserTest extends TestCase
{
    public function testParseSimpleDaily(): void
    {
        $rrule = "FREQ=DAILY;INTERVAL=2;COUNT=10";
        $rule = RruleParser::parse($rrule);

        $this->assertEquals(Frequency::DAILY, $rule->frequency);
        $this->assertEquals(2, $rule->interval);
        $this->assertEquals(10, $rule->count);
    }

    public function testParseWeeklyWithDays(): void
    {
        $rrule = "FREQ=WEEKLY;BYDAY=MO,FR;UNTIL=20261231T235959Z";
        $rule = RruleParser::parse($rrule);

        $this->assertEquals(Frequency::WEEKLY, $rule->frequency);
        $this->assertEquals(['MO', 'FR'], $rule->byDay);
        $this->assertInstanceOf(DateTimeImmutable::class, $rule->until);
        $this->assertEquals('2026-12-31', $rule->until->format('Y-m-d'));
    }
}
