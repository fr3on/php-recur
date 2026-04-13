<?php

declare(strict_types=1);

namespace Fr3on\Recur\Builder;

use DateTimeImmutable;
use Fr3on\Recur\Rule\Frequency;
use Fr3on\Recur\Rule\Rule;
use Fr3on\Recur\Rule\Weekday;
use Fr3on\Recur\Iterator\RecurrenceIterator;
use Fr3on\Recur\Exceptions\InfiniteRecurrenceException;
use Generator;

/**
 * Fluent builder for Recurrence Rules.
 */
class RuleBuilder
{
    private int $interval = 1;
    private ?DateTimeImmutable $until = null;
    private ?int $count = null;
    /** @var array<string> */
    private array $byDay = [];
    /** @var array<int> */
    private array $byMonth = [];
    /** @var array<int> */
    private array $byMonthDay = [];
    /** @var array<int> */
    private array $byYearDay = [];
    /** @var array<int> */
    private array $byWeekNo = [];
    /** @var array<int> */
    private array $bySetPos = [];
    private Weekday $weekStart = Weekday::MO;
    /** @var array<DateTimeImmutable> */
    private array $exdates = [];
    /** @var array<DateTimeImmutable> */
    private array $rdates = [];
    private ?DateTimeImmutable $startDate = null;

    public function __construct(private readonly Frequency $frequency) {}

    public function interval(int $interval): self
    {
        $this->interval = $interval;
        return $this;
    }

    public function until(DateTimeImmutable $until): self
    {
        $this->until = $until;
        return $this;
    }

    public function count(int $count): self
    {
        $this->count = $count;
        return $this;
    }

    public function on(Weekday|string ...$days): self
    {
        foreach ($days as $day) {
            $this->byDay[] = $day instanceof Weekday ? $day->value : $day;
        }
        return $this;
    }

    public function inMonths(int ...$months): self
    {
        $this->byMonth = array_merge($this->byMonth, $months);
        return $this;
    }

    public function onDaysOfMonth(int ...$days): self
    {
        $this->byMonthDay = array_merge($this->byMonthDay, $days);
        return $this;
    }

    public function atPositions(int ...$positions): self
    {
        $this->bySetPos = array_merge($this->bySetPos, $positions);
        return $this;
    }

    public function starting(DateTimeImmutable $startDate): self
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function weekStartsOn(Weekday $day): self
    {
        $this->weekStart = $day;
        return $this;
    }

    public function except(DateTimeImmutable ...$dates): self
    {
        $this->exdates = array_merge($this->exdates, $dates);
        return $this;
    }

    public function also(DateTimeImmutable ...$dates): self
    {
        $this->rdates = array_merge($this->rdates, $dates);
        return $this;
    }

    public function build(): Rule
    {
        return new Rule(
            frequency: $this->frequency,
            interval: $this->interval,
            until: $this->until,
            count: $this->count,
            byDay: $this->byDay,
            byMonth: $this->byMonth,
            byMonthDay: $this->byMonthDay,
            byYearDay: $this->byYearDay,
            byWeekNo: $this->byWeekNo,
            bySetPos: $this->bySetPos,
            weekStart: $this->weekStart,
            exdates: $this->exdates,
            rdates: $this->rdates,
        );
    }

    /**
     * Start iterating occurrences.
     * 
     * @return Generator<DateTimeImmutable>
     */
    public function occurrences(?DateTimeImmutable $start = null): Generator
    {
        $rule = $this->build();
        $start = $start ?? $this->startDate ?? new DateTimeImmutable();
        
        $iterator = new RecurrenceIterator($rule, $start);
        yield from $iterator->iterate();
    }

    /**
     * Get the next N occurrences.
     * 
     * @param int $limit
     * @param DateTimeImmutable|null $start
     * @return array<DateTimeImmutable>
     */
    public function take(int $limit, ?DateTimeImmutable $start = null): array
    {
        $results = [];
        $count = 0;
        foreach ($this->occurrences($start) as $date) {
            $results[] = $date;
            $count++;
            if ($count >= $limit) {
                break;
            }
        }
        return $results;
    }

    /**
     * Get all occurrences as an array.
     * 
     * @param int|null $limit
     * @return array<DateTimeImmutable>
     */
    public function toArray(?int $limit = null): array
    {
        if ($limit === null && $this->count === null && $this->until === null) {
            throw new InfiniteRecurrenceException("Cannot materialise an infinite recurrence set into an array. Provide a limit.");
        }

        $results = [];
        foreach ($this->occurrences() as $date) {
            $results[] = $date;
            if ($limit !== null && count($results) >= $limit) {
                break;
            }
        }
        return $results;
    }

    /**
     * Get the single next occurrence.
     */
    public function next(): ?DateTimeImmutable
    {
        foreach ($this->occurrences() as $date) {
            return $date;
        }
        return null;
    }

    /**
     * Get the first occurrence after a specific pivot date.
     */
    public function nextAfter(DateTimeImmutable $pivot): ?DateTimeImmutable
    {
        foreach ($this->occurrences($pivot) as $date) {
            if ($date > $pivot) {
                return $date;
            }
        }
        return null;
    }
}
