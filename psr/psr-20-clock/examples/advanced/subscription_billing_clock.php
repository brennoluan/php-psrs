<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr20\Examples\SubscriptionRenewalPolicy;
use Psr20\Implementations\FrozenClock;

$dueDate = new DateTimeImmutable('2026-12-10T23:59:59+00:00');
$clock = FrozenClock::fromString('2026-12-09T09:00:00+00:00');
$policy = new SubscriptionRenewalPolicy($clock, gracePeriodDays: 5);

echo 'Dia 09/12 => ' . $policy->evaluateStatus($dueDate) . PHP_EOL;

$clock->setTo(new DateTimeImmutable('2026-12-13T12:00:00+00:00'));
echo 'Dia 13/12 => ' . $policy->evaluateStatus($dueDate) . PHP_EOL;

$clock->setTo(new DateTimeImmutable('2026-12-16T00:00:01+00:00'));
echo 'Dia 16/12 => ' . $policy->evaluateStatus($dueDate) . PHP_EOL;
