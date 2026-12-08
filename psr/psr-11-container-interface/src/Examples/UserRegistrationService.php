<?php

declare(strict_types=1);

namespace Psr11\Examples;

/**
 * Serviço de negócio que recebe suas dependências via construtor (nunca recebe o container inteiro).
 */
final readonly class UserRegistrationService
{
    public function __construct(
        private MailerInterface $mailer,
    ) {
    }

    public function register(string $name, string $email): string
    {
        return $this->mailer->send(
            $email,
            'Bem-vindo(a)!',
            sprintf('Olá %s, sua conta foi ativada com sucesso.', $name),
        );
    }
}
