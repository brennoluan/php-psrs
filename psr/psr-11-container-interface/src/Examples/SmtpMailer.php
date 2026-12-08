<?php

declare(strict_types=1);

namespace Psr11\Examples;

final readonly class SmtpMailer implements MailerInterface
{
    public function __construct(
        private string $host = 'smtp.php-standards.local',
    ) {
    }

    public function send(string $to, string $subject, string $body): string
    {
        return sprintf('[SMTP %s] Para: %s | Assunto: %s | %s', $this->host, $to, $subject, $body);
    }
}
