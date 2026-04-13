<?php

declare(strict_types=1);

namespace Fr3on\Recur\Tests\Parser;

use PHPUnit\Framework\TestCase;
use Fr3on\Recur\Parser\RruleParser;
use Fr3on\Recur\Parser\RruleSerializer;
use Fr3on\Recur\Rule\Frequency;
use DateTimeImmutable;

class RoundtripTest extends TestCase
{
    public function testRoundtripSimple(): void
    {
        $rrule = "FREQ=WEEKLY;INTERVAL=2;COUNT=10;BYDAY=MO,FR";
        $rule = RruleParser::parse($rrule);
        $serialized = RruleSerializer::serialize($rule);

        $this->assertEquals($rrule, $serialized);
        
        $rule2 = RruleParser::parse($serialized);
        $this->assertEquals($rule->frequency, $rule2->frequency);
        $this->assertEquals($rule->interval, $rule2->interval);
        $this->assertEquals($rule->byDay, $rule2->byDay);
    }
}
