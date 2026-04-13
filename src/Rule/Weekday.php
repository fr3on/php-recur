<?php

declare(strict_types=1);

namespace Fr3on\Recur\Rule;

/**
 * Days of the week for recurrence rules.
 * 
 * Includes support for "nth" occurrences (e.g., "second Monday").
 */
enum Weekday: string
{
    case MO = 'MO';
    case TU = 'TU';
    case WE = 'WE';
    case TH = 'TH';
    case FR = 'FR';
    case SA = 'SA';
    case SU = 'SU';

    /**
     * Create an Occurrence of this weekday at a specific position.
     * 
     * @param int $nth Positive or negative integer (e.g., 1 for first, -1 for last)
     * @return string The string representation for RRULE (e.g., "2MO", "-1FR")
     */
    public function nth(int $nth): string
    {
        return $nth . $this->value;
    }

    /**
     * Convert to PHP's numeric representation (0 = Sunday, 1 = Monday, etc.)
     */
    public function toNumeric(): int
    {
        return match($this) {
            self::SU => 0,
            self::MO => 1,
            self::TU => 2,
            self::WE => 3,
            self::TH => 4,
            self::FR => 5,
            self::SA => 6,
        };
    }
}
