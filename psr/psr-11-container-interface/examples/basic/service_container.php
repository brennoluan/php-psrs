<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr\Container\ContainerInterface;
use Psr11\Examples\MailerInterface;
use Psr11\Examples\SmtpMailer;
use Psr11\Examples\UserRegistrationService;
use Psr11\Implementations\SimpleContainer;

$container = new SimpleContainer();

$container->set(MailerInterface::class, static fn (): MailerInterface => new SmtpMailer('mail.example.org'));
$container->set(
    UserRegistrationService::class,
    static function (ContainerInterface $c): UserRegistrationService {
        /** @var MailerInterface $mailer */
        $mailer = $c->get(MailerInterface::class);

        return new UserRegistrationService($mailer);
    },
);

/** @var UserRegistrationService $registration */
$registration = $container->get(UserRegistrationService::class);
echo $registration->register('Clara', 'clara@example.org') . PHP_EOL;
