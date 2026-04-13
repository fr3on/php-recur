<?php

declare(strict_types=1);

namespace Fr3on\Recur;

use DateTimeImmutable;
use Fr3on\Recur\Rule\Frequency;
use Fr3on\Recur\Rule\Rule;
use Fr3on\Recur\Builder\RuleBuilder;
use Fr3on\Recur\Parser\RruleParser;

/**
 * Main entry point for the recurrence library.
 */
final class Recur
{
    private function __construct() {}

    public static function daily(): RuleBuilder
    {
        return new RuleBuilder(Frequency::DAILY);
    }

    public static function weekly(): RuleBuilder
    {
        return new RuleBuilder(Frequency::WEEKLY);
    }

    public static function monthly(): RuleBuilder
    {
        return new RuleBuilder(Frequency::MONTHLY);
    }

    public static function yearly(): RuleBuilder
    {
        return new RuleBuilder(Frequency::YEARLY);
    }

    /**
     * Create a rule from an RRULE string.
     */
    public static function fromRrule(string $rrule, ?DateTimeImmutable $startDate = null): RuleBuilder
    {
        $rule = RruleParser::parse($rrule, $startDate);
        
        $builder = new RuleBuilder($rule->frequency);
        $builder->interval($rule->interval);
        
        if ($rule->byDay) $builder->on(...$rule->byDay);
        if ($rule->byMonth) $builder->inMonths(...$rule->byMonth);
        if ($rule->byMonthDay) $builder->onDaysOfMonth(...$rule->byMonthDay);
        if ($rule->bySetPos) $builder->atPositions(...$rule->bySetPos);
        if ($rule->until) $builder->until($rule->until);
        if ($rule->count) $builder->count($rule->count);
        
        if ($startDate) {
            $builder->starting($startDate);
        }
        
        return $builder;
    }
}
