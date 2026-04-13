<?php

declare(strict_types=1);

namespace Fr3on\Recur\Rule;

use DateTimeImmutable;

/**
 * A readonly representation of an iCal recurrence rule (RRULE).
 * 
 * Implements section 3.8.5.3 of RFC 5545.
 */
readonly class Rule
{
    /**
     * @param Frequency $frequency The frequency of the recurrence (DAILY, WEEKLY, etc.).
     * @param int $interval The interval at which the rule repeats (default 1).
     * @param DateTimeImmutable|null $until The end date of the recurrence.
     * @param int|null $count The maximum number of occurrences.
     * @param array<string> $byDay Days of the week (e.g., ["MO", "2FR", "-1SU"]).
     * @param array<int> $byMonth Months of the year (1-12).
     * @param array<int> $byMonthDay Days of the month (1-31, -31 to -1).
     * @param array<int> $byYearDay Days of the year (1-366, -366 to -1).
     * @param array<int> $byWeekNo Weeks of the year (1-53, -53 to -1).
     * @param array<int> $bySetPos Positions in the generated set (e.g., [-1] for last).
     * @param Weekday $weekStart The day of the week that the week starts on (default Monday).
     * @param array<DateTimeImmutable> $exdates Specific dates to exclude.
     * @param array<DateTimeImmutable> $rdates Specific dates to include.
     */
    public function __construct(
        public Frequency $frequency,
        public int $interval = 1,
        public ?DateTimeImmutable $until = null,
        public ?int $count = null,
        public array $byDay = [],
        public array $byMonth = [],
        public array $byMonthDay = [],
        public array $byYearDay = [],
        public array $byWeekNo = [],
        public array $bySetPos = [],
        public Weekday $weekStart = Weekday::MO,
        public array $exdates = [],
        public array $rdates = [],
    ) {}
}
