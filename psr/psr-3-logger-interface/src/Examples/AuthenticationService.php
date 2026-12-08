<?php

declare(strict_types=1);

namespace Psr3\Examples;

use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use RuntimeException;

/**
 * Serviço de autenticação desacoplado de qualquer biblioteca concreta de logs.
 * Depende exclusivamente do contrato oficial Psr\Log\LoggerInterface (PSR-3).
 */
final class AuthenticationService
{
    private const int MAX_FAILED_ATTEMPTS = 3;

    /** @var array<string, int> */
    private array $failedAttempts = [];

    /**
     * @param array<string, string> $usersPasswordHashes Mapa email => hash password_hash()
     */
    public function __construct(
        private readonly array $usersPasswordHashes,
        private readonly LoggerInterface $logger = new NullLogger(),
    ) {
    }

    public function authenticate(string $email, string $plainPassword): bool
    {
        if ($email === '') {
            $this->logger->error('Tentativa de login com e-mail vazio.', [
                'exception' => new RuntimeException('Email must not be empty.'),
            ]);

            return false;
        }

        if (($this->failedAttempts[$email] ?? 0) >= self::MAX_FAILED_ATTEMPTS) {
            $this->logger->alert('Conta bloqueada temporariamente por excesso de falhas para {email}.', [
                'email' => $email,
                'attempts' => $this->failedAttempts[$email],
            ]);

            return false;
        }

        $hash = $this->usersPasswordHashes[$email] ?? null;

        if ($hash === null || !password_verify($plainPassword, $hash)) {
            $this->failedAttempts[$email] = ($this->failedAttempts[$email] ?? 0) + 1;

            $this->logger->warning('Falha de autenticação para {email} (tentativa {attempt}).', [
                'email' => $email,
                'attempt' => $this->failedAttempts[$email],
            ]);

            return false;
        }

        $this->failedAttempts[$email] = 0;

        $this->logger->info('Usuário {email} autenticado com sucesso.', [
            'email' => $email,
        ]);

        return true;
    }
}
