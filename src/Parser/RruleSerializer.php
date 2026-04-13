<?php

declare(strict_types=1);

namespace Fr3on\Recur\Parser;

use Fr3on\Recur\Rule\Rule;
use Fr3on\Recur\Rule\Frequency;
use Fr3on\Recur\Rule\Weekday;

/**
 * Serializes Rule objects into RFC 5545 RRULE strings.
 */
class RruleSerializer
{
    public static function serialize(Rule $rule): string
    {
        $parts = [];

        $parts[] = 'FREQ=' . $rule->frequency->value;

        if ($rule->interval > 1) {
            $parts[] = 'INTERVAL=' . $rule->interval;
        }

        if ($rule->count !== null) {
            $parts[] = 'COUNT=' . $rule->count;
        }

        if ($rule->until !== null) {
            $parts[] = 'UNTIL=' . $rule->until->format('Ymd\THis\Z');
        }

        if (!empty($rule->byMonth)) {
            $parts[] = 'BYMONTH=' . implode(',', $rule->byMonth);
        }

        if (!empty($rule->byDay)) {
            $parts[] = 'BYDAY=' . implode(',', $rule->byDay);
        }

        if (!empty($rule->byMonthDay)) {
            $parts[] = 'BYMONTHDAY=' . implode(',', $rule->byMonthDay);
        }

        if (!empty($rule->byYearDay)) {
            $parts[] = 'BYYEARDAY=' . implode(',', $rule->byYearDay);
        }

        if (!empty($rule->byWeekNo)) {
            $parts[] = 'BYWEEKNO=' . implode(',', $rule->byWeekNo);
        }

        if (!empty($rule->bySetPos)) {
            $parts[] = 'BYSETPOS=' . implode(',', $rule->bySetPos);
        }

        if ($rule->weekStart !== Weekday::MO) {
            $parts[] = 'WKST=' . $rule->weekStart->value;
        }

        return implode(';', $parts);
    }
}
