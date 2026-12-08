<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr\Log\LogLevel;
use Psr3\Implementations\ConsoleLogger;

$logger = new ConsoleLogger(minimumLevel: LogLevel::INFO);

$logger->debug('Esta mensagem de debug será filtrada pelo nível mínimo INFO.');
$logger->info('Aplicação iniciada no ambiente {env}.', ['env' => 'production']);
$logger->warning('Uso de memória acima de {percent}%.', ['percent' => 82]);
$logger->error('Falha ao conectar ao serviço de pagamentos.', [
    'exception' => new RuntimeException('Connection timed out after 3000ms'),
]);
