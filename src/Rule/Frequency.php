<?php

declare(strict_types=1);

namespace Fr3on\Recur\Rule;

/**
 * Frequency of the recurrence rule.
 * 
 * Based on RFC 5545 section 3.3.10.
 */
enum Frequency: string
{
    case SECONDLY = 'SECONDLY';
    case MINUTELY = 'MINUTELY';
    case HOURLY = 'HOURLY';
    case DAILY = 'DAILY';
    case WEEKLY = 'WEEKLY';
    case MONTHLY = 'MONTHLY';
    case YEARLY = 'YEARLY';
}
