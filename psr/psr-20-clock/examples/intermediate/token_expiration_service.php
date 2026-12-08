<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr20\Examples\AccessTokenService;
use Psr20\Implementations\FrozenClock;

$clock = FrozenClock::fromString('2026-12-08T10:00:00+00:00');
$tokens = new AccessTokenService($clock, ttlSeconds: 300);

$issued = $tokens->issue('user-99');

echo 'Token emitido em : ' . $issued['issuedAt']->format(DateTimeInterface::ATOM) . PHP_EOL;
echo 'Expira em        : ' . $issued['expiresAt']->format(DateTimeInterface::ATOM) . PHP_EOL;
echo 'Válido agora?    : ' . ($tokens->isValid($issued) ? 'sim' : 'não') . PHP_EOL;

$clock->advanceBy(new DateInterval('PT5M'));
echo 'Válido após 5min?: ' . ($tokens->isValid($issued) ? 'sim' : 'não') . PHP_EOL;
