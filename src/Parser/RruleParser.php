<?php

declare(strict_types=1);

namespace Fr3on\Recur\Parser;

use DateTimeImmutable;
use Fr3on\Recur\Rule\Rule;
use Fr3on\Recur\Rule\Frequency;
use Fr3on\Recur\Rule\Weekday;
use InvalidArgumentException;

/**
 * Parses iCal RRULE strings into Rule objects.
 */
class RruleParser
{
    public static function parse(string $rrule, ?DateTimeImmutable $startDate = null): Rule
    {
        $parts = explode(';', strtoupper($rrule));
        $params = [];

        foreach ($parts as $part) {
            if (strpos($part, '=') === false) continue;
            [$key, $value] = explode('=', $part, 2);
            $params[$key] = $value;
        }

        if (!isset($params['FREQ'])) {
            throw new InvalidArgumentException("RRULE must contain FREQUENCY (FREQ)");
        }

        $frequency = Frequency::from($params['FREQ']);
        $interval = isset($params['INTERVAL']) ? (int)$params['INTERVAL'] : 1;
        
        $until = null;
        if (isset($params['UNTIL'])) {
            $until = new DateTimeImmutable($params['UNTIL']);
        }

        $count = isset($params['COUNT']) ? (int)$params['COUNT'] : null;

        $byDay = isset($params['BYDAY']) ? explode(',', $params['BYDAY']) : [];
        $byMonth = isset($params['BYMONTH']) ? array_map('intval', explode(',', $params['BYMONTH'])) : [];
        $byMonthDay = isset($params['BYMONTHDAY']) ? array_map('intval', explode(',', $params['BYMONTHDAY'])) : [];
        $byYearDay = isset($params['BYYEARDAY']) ? array_map('intval', explode(',', $params['BYYEARDAY'])) : [];
        $byWeekNo = isset($params['BYWEEKNO']) ? array_map('intval', explode(',', $params['BYWEEKNO'])) : [];
        $bySetPos = isset($params['BYSETPOS']) ? array_map('intval', explode(',', $params['BYSETPOS'])) : [];

        $weekStart = Weekday::MO;
        if (isset($params['WKST'])) {
            $weekStart = Weekday::from($params['WKST']);
        }

        return new Rule(
            frequency: $frequency,
            interval: $interval,
            until: $until,
            count: $count,
            byDay: $byDay,
            byMonth: $byMonth,
            byMonthDay: $byMonthDay,
            byYearDay: $byYearDay,
            byWeekNo: $byWeekNo,
            bySetPos: $bySetPos,
            weekStart: $weekStart
        );
    }
}
