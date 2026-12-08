<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr11\Examples\MailerInterface;
use Psr11\Examples\SmtpMailer;
use Psr11\Examples\UserRegistrationService;
use Psr11\Implementations\AutowiringContainer;

// Composição modular: cada módulo registra suas próprias dependências na camada de bootstrap
$registerMailModule = static function (AutowiringContainer $container): void {
    $container->instance('mail.host', 'smtp.prod.internal');
    $container->set(
        MailerInterface::class,
        static function (ContainerInterface $c): MailerInterface {
            /** @var string $host */
            $host = $c->get('mail.host');

            return new SmtpMailer($host);
        },
    );
};

$container = new AutowiringContainer();
$registerMailModule($container);

/** @var UserRegistrationService $service */
$service = $container->get(UserRegistrationService::class);
echo $service->register('Beatriz', 'beatriz@example.org') . PHP_EOL;

// Demonstração do contrato de exceção da PSR-11
try {
    $container->get('service.nao.registrado');
} catch (NotFoundExceptionInterface $exception) {
    echo 'Exceção PSR-11 capturada: ' . $exception->getMessage() . PHP_EOL;
}
