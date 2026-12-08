<?php

declare(strict_types=1);

namespace Psr14\Examples;

final readonly class UserRegisteredEvent implements AuditTrailEventInterface
{
    public function __construct(
        public string $userId,
        public string $email,
    ) {
    }

    public function auditSummary(): string
    {
        return sprintf('UserRegistered(%s, %s)', $this->userId, $this->email);
    }
}
