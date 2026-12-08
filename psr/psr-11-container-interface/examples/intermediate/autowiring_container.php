<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr11\Examples\MailerInterface;
use Psr11\Examples\SmtpMailer;
use Psr11\Examples\UserRegistrationService;
use Psr11\Implementations\AutowiringContainer;

$container = new AutowiringContainer();

// Apenas vinculamos a interface à implementação concreta; UserRegistrationService é resolvido via autowiring!
$container->set(MailerInterface::class, static fn (): MailerInterface => new SmtpMailer('smtp.autowire.local'));

/** @var UserRegistrationService $registration */
$registration = $container->get(UserRegistrationService::class);
echo $registration->register('Lucas', 'lucas@example.org') . PHP_EOL;
