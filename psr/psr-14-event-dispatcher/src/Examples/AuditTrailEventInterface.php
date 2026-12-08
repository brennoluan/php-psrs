<?php

declare(strict_types=1);

namespace Psr14\Examples;

interface AuditTrailEventInterface
{
    public function auditSummary(): string;
}
