# php-recur

A modern, high-performance PHP 8.4+ library for recurring date/time rules (iCal RRULE).

[![CI](https://github.com/fr3on/php-recur/actions/workflows/ci.yml/badge.svg)](https://github.com/fr3on/php-recur/actions)
[![PHP Version](https://img.shields.io/badge/php-8.4%2B-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

## Features

- **PHP 8.4+ Optimized**: Leverages modern features like `readonly` classes, enums, and Generators.
- **Lazy Iteration**: Processes occurrences one-by-one, making it safe for infinite rules.
- **Timezone Aware**: Correctly handles DST transitions across all timezones.
- **RFC 5545 Compliant**: Implements the iCal RRULE specification including complex expansion logic.
- **Fluent Builder**: Developer-friendly API for common recurrence patterns.

## Installation

```bash
composer require fr3on/php-recur
```

## Quick Start

### Basic Daily Recurrence
```php
use Fr3on\Recur\Recur;

$occurrences = Recur::daily()
    ->starting(new DateTimeImmutable('2026-04-13'))
    ->count(10)
    ->take(10);
```

### Complex Monthly Rule
```php
use Fr3on\Recur\Recur;
use Fr3on\Recur\Rule\Weekday;

// Second Monday of every month
$builder = Recur::monthly()
    ->on(Weekday::MO->nth(2))
    ->take(12);
```

### Parsing RRULE Strings
```php
$builder = Recur::fromRrule("FREQ=WEEKLY;BYDAY=MO,WE,FR;COUNT=10");
foreach ($builder->occurrences() as $date) {
    echo $date->format('Y-m-d');
}
```

## Development

### Running Tests
```bash
composer test
```

### Static Analysis
```bash
composer analyse
```

## License

MIT License. See [LICENSE](LICENSE) for details.
