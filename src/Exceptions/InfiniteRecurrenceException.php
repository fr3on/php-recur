<?php

declare(strict_types=1);

namespace Fr3on\Recur\Exceptions;

use RuntimeException;

/**
 * Thrown when an infinite recurrence set is asked for as an array with no limit.
 */
class InfiniteRecurrenceException extends RuntimeException
{
}
