<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr20\Implementations\FrozenClock;
use Psr20\Implementations\SystemClock;

$systemClock = new SystemClock(new DateTimeZone('UTC'));
$frozenClock = FrozenClock::fromString('2026-12-08T12:00:00+00:00');

echo 'SystemClock (UTC): ' . $systemClock->now()->format(DateTimeInterface::ATOM) . PHP_EOL;
echo 'FrozenClock antes: ' . $frozenClock->now()->format(DateTimeInterface::ATOM) . PHP_EOL;

$frozenClock->advanceBy(new DateInterval('PT45M'));
echo 'FrozenClock +45m : ' . $frozenClock->now()->format(DateTimeInterface::ATOM) . PHP_EOL;
