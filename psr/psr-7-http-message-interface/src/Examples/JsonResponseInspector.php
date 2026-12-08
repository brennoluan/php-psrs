<?php

declare(strict_types=1);

namespace Psr7\Examples;

use JsonException;
use Psr\Http\Message\ResponseInterface;

/**
 * Formata e inspeciona respostas JSON operando exclusivamente sobre PSR-7 (ResponseInterface).
 * Funciona com qualquer implementação PSR-7 (nossa didática, Nyholm, Guzzle, Laminas Diactoros).
 */
final class JsonResponseInspector
{
    /**
     * @return array{status: int, reason: string, contentType: string, payload: array<mixed>}
     */
    public function inspect(ResponseInterface $response): array
    {
        $body = (string) $response->getBody();

        try {
            $decoded = $body !== '' ? json_decode($body, true, 512, JSON_THROW_ON_ERROR) : [];
        } catch (JsonException) {
            $decoded = [];
        }

        return [
            'status' => $response->getStatusCode(),
            'reason' => $response->getReasonPhrase(),
            'contentType' => $response->getHeaderLine('Content-Type'),
            'payload' => is_array($decoded) ? $decoded : [],
        ];
    }
}
