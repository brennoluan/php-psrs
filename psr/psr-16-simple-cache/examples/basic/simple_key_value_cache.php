<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr16\Implementations\InMemorySimpleCache;

$cache = new InMemorySimpleCache();

$cache->set('feature.dark_mode', true, ttl: 120);
$cache->setMultiple([
    'app.name' => 'PHP Standards',
    'app.locale' => 'pt_BR',
], ttl: 300);

$values = $cache->getMultiple(['feature.dark_mode', 'app.name', 'app.missing'], default: 'N/A');

foreach ($values as $key => $value) {
    echo sprintf("- %s => %s\n", $key, is_bool($value) ? ($value ? 'true' : 'false') : (is_scalar($value) ? (string) $value : get_debug_type($value)));
}
