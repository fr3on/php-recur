<?php

declare(strict_types=1);

namespace Fr3on\Recur\Iterator;

use DateTimeImmutable;
use Fr3on\Recur\Rule\Rule;
use Fr3on\Recur\Rule\Frequency;
use Fr3on\Recur\Rule\Weekday;
use Fr3on\Recur\Exceptions\InfiniteRecurrenceException;
use Generator;

/**
 * Iterates through occurrences based on a Rule and a Start Date.
 */
class RecurrenceIterator
{
    private DateTimeImmutable $currentPeriod;
    private int $count = 0;

    public function __construct(
        private readonly Rule $rule,
        private readonly DateTimeImmutable $startDate
    ) {
        $this->currentPeriod = $startDate;
    }

    /**
     * @return Generator<DateTimeImmutable>
     */
    public function iterate(): Generator
    {
        while (true) {
            if ($this->rule->count !== null && $this->count >= $this->rule->count) {
                return;
            }

            /** @var array<DateTimeImmutable> $currentSet */
            $currentSet = [];
            foreach ($this->generateForPeriod($this->currentPeriod) as $occurrence) {
                /** @var DateTimeImmutable $occurrence */
                if ($this->shouldInclude($occurrence)) {
                    $currentSet[] = $occurrence;
                }
            }

            if (!empty($currentSet)) {
                usort($currentSet, fn(DateTimeImmutable $a, DateTimeImmutable $b) => $a <=> $b);
                // array_unique doesn't work well with objects, use a simple loop
                $uniqueSet = [];
                $seen = [];
                foreach ($currentSet as $d) {
                    $key = $d->format('Y-m-d H:i:s');
                    if (!isset($seen[$key])) {
                        $uniqueSet[] = $d;
                        $seen[$key] = true;
                    }
                }
                $currentSet = $uniqueSet;
            }

            if (!empty($this->rule->bySetPos) && !empty($currentSet)) {
                $filteredSet = [];
                foreach ($this->rule->bySetPos as $pos) {
                    if ($pos > 0) {
                        if (isset($currentSet[$pos - 1])) {
                            $filteredSet[] = $currentSet[$pos - 1];
                        }
                    } elseif ($pos < 0) {
                        $idx = count($currentSet) + $pos;
                        if (isset($currentSet[$idx])) {
                            $filteredSet[] = $currentSet[$idx];
                        }
                    }
                }
                usort($filteredSet, fn(DateTimeImmutable $a, DateTimeImmutable $b) => $a <=> $b);
                $currentSet = $filteredSet;
            }

            foreach ($currentSet as $occurrence) {
                if ($occurrence < $this->startDate) {
                    continue;
                }

                if ($this->rule->until !== null && $occurrence > $this->rule->until) {
                    return;
                }

                yield $occurrence;
                $this->count++;
                
                if ($this->rule->count !== null && $this->count >= $this->rule->count) {
                    return;
                }
            }

            $this->currentPeriod = $this->nextPeriod($this->currentPeriod);
            
            if ($this->count > 10000) {
                throw new InfiniteRecurrenceException('Safety limit exceeded.');
            }
            
            if ($this->rule->until !== null && $this->currentPeriod > $this->rule->until->modify('+1 year')) {
                return;
            }
        }
    }

    private function generateForPeriod(DateTimeImmutable $period): Generator
    {
        switch ($this->rule->frequency) {
            case Frequency::DAILY:
                yield $period;
                break;

            case Frequency::WEEKLY:
                if (empty($this->rule->byDay)) {
                    yield $period;
                } else {
                    $weekStart = $this->getStartOfWeek($period);
                    foreach ($this->rule->byDay as $dayStr) {
                        $day = $this->parseDay($dayStr);
                        $diff = $day->toNumeric() - $this->rule->weekStart->toNumeric();
                        if ($diff < 0) $diff += 7;
                        
                        $occurrence = $weekStart->modify("+{$diff} days");
                        yield $this->preserveTime($occurrence, $period);
                    }
                }
                break;

            case Frequency::MONTHLY:
                if (empty($this->rule->byMonthDay) && empty($this->rule->byDay)) {
                    yield $period;
                } elseif (!empty($this->rule->byMonthDay)) {
                    foreach ($this->rule->byMonthDay as $day) {
                        if ($day < 0) {
                            $lastDay = (int)$period->format('t');
                            $day = $lastDay + $day + 1;
                        }
                        if ($day < 1 || $day > 31) continue;
                        
                        try {
                            $occurrence = $period->setDate((int)$period->format('Y'), (int)$period->format('n'), $day);
                            if ((int)$occurrence->format('n') === (int)$period->format('n')) {
                                yield $this->preserveTime($occurrence, $period);
                            }
                        } catch (\Exception) {}
                    }
                } elseif (!empty($this->rule->byDay)) {
                    foreach ($this->rule->byDay as $dayStr) {
                        yield from $this->getNthDayInMonth($period, $dayStr);
                    }
                }
                break;

            case Frequency::YEARLY:
                if (empty($this->rule->byMonth)) {
                    yield from $this->generateForMonth($period);
                } else {
                    foreach ($this->rule->byMonth as $month) {
                        $monthPeriod = $period->setDate((int)$period->format('Y'), $month, 1);
                        yield from $this->generateForMonth($monthPeriod);
                    }
                }
                break;

            default:
                yield $period;
        }
    }

    private function generateForMonth(DateTimeImmutable $monthPeriod): Generator
    {
        yield from $this->generateForPeriod($monthPeriod);
    }

    private function getNthDayInMonth(DateTimeImmutable $period, string $dayStr): Generator
    {
        $nth = 0;
        $dayCode = $dayStr;
        
        if (preg_match('/^([+-]?\d+)([A-Z]{2})$/', $dayStr, $matches)) {
            $nth = (int)$matches[1];
            $dayCode = (string)$matches[2];
        } else {
            $dayCode = $dayStr;
        }
        
        $weekday = Weekday::from($dayCode);
        $month = (int)$period->format('n');
        $year = (int)$period->format('Y');
        
        $found = [];
        $lastDay = (int)$period->format('t');
        
        for ($d = 1; $d <= $lastDay; $d++) {
            $currentDate = $period->setDate($year, $month, $d);
            if ((int)$currentDate->format('w') === $weekday->toNumeric()) {
                $found[] = $currentDate;
            }
        }
        
        if ($nth === 0) {
            foreach ($found as $f) {
                yield $this->preserveTime($f, $period);
            }
        } elseif ($nth > 0) {
            if (isset($found[$nth - 1])) {
                yield $this->preserveTime($found[$nth - 1], $period);
            }
        } else {
            $idx = count($found) + $nth;
            if (isset($found[$idx])) {
                yield $this->preserveTime($found[$idx], $period);
            }
        }
    }

    private function nextPeriod(DateTimeImmutable $date): DateTimeImmutable
    {
        $interval = $this->rule->interval;
        return match ($this->rule->frequency) {
            Frequency::DAILY => $date->modify("+{$interval} day"),
            Frequency::WEEKLY => $date->modify("+{$interval} week"),
            Frequency::MONTHLY => $date->modify("+{$interval} month"),
            Frequency::YEARLY => $date->modify("+{$interval} year"),
            default => $date->modify("+{$interval} day"),
        };
    }

    private function getStartOfWeek(DateTimeImmutable $date): DateTimeImmutable
    {
        $currentDay = (int)$date->format('w');
        $targetStart = $this->rule->weekStart->toNumeric();
        $diff = $currentDay - $targetStart;
        if ($diff < 0) $diff += 7;
        return $date->modify("-{$diff} days")->setTime(0, 0, 0);
    }

    private function preserveTime(DateTimeImmutable $target, DateTimeImmutable $source): DateTimeImmutable
    {
        return $target->setTime(
            (int)$source->format('G'),
            (int)$source->format('i'),
            (int)$source->format('s')
        );
    }

    private function parseDay(string $dayStr): Weekday
    {
        $code = substr($dayStr, -2);
        return Weekday::from($code);
    }

    private function shouldInclude(DateTimeImmutable $date): bool
    {
        foreach ($this->rule->exdates as $exdate) {
            if ($exdate->format('Y-m-d H:i:s') === $date->format('Y-m-d H:i:s')) {
                return false;
            }
        }

        if (!empty($this->rule->byMonth)) {
            if (!in_array((int)$date->format('n'), $this->rule->byMonth, true)) {
                return false;
            }
        }

        return true;
    }
}
