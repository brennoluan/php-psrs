<?php

declare(strict_types=1);

namespace Psr11\Examples;

interface MailerInterface
{
    public function send(string $to, string $subject, string $body): string;
}
