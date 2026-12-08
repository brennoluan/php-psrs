<?php

declare(strict_types=1);

namespace Psr7\Implementations;

use InvalidArgumentException;
use Psr\Http\Message\MessageInterface;
use Psr\Http\Message\StreamInterface;

/**
 * Base imutável para mensagens HTTP (Request e Response) conforme PSR-7.
 * Preserva o casing original dos cabeçalhos enquanto realiza buscas case-insensitive.
 */
abstract class AbstractMessage implements MessageInterface
{
    protected string $protocolVersion = '1.1';

    /** @var array<string, list<string>> */
    protected array $headers = [];

    /** @var array<string, string> Mapa lowercase => nome original do cabeçalho */
    protected array $headerNames = [];

    protected StreamInterface $body;

    /**
     * @param array<string, string|list<string>> $headers
     */
    public function __construct(
        array $headers = [],
        ?StreamInterface $body = null,
        string $protocolVersion = '1.1',
    ) {
        $this->protocolVersion = $protocolVersion;
        $this->body = $body ?? Stream::fromString('');

        foreach ($headers as $name => $value) {
            $normalized = strtolower($name);
            $values = $this->normalizeHeaderValues($value);
            if (isset($this->headerNames[$normalized])) {
                $existingName = $this->headerNames[$normalized];
                $this->headers[$existingName] = array_merge($this->headers[$existingName], $values);
            } else {
                $this->headerNames[$normalized] = $name;
                $this->headers[$name] = $values;
            }
        }
    }

    public function getProtocolVersion(): string
    {
        return $this->protocolVersion;
    }

    public function withProtocolVersion(string $version): static
    {
        if ($version === $this->protocolVersion) {
            return $this;
        }

        $clone = clone $this;
        $clone->protocolVersion = $version;

        return $clone;
    }

    /**
     * @return array<string, list<string>>
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function hasHeader(string $name): bool
    {
        return isset($this->headerNames[strtolower($name)]);
    }

    /**
     * @return list<string>
     */
    public function getHeader(string $name): array
    {
        $normalized = strtolower($name);
        if (!isset($this->headerNames[$normalized])) {
            return [];
        }

        return $this->headers[$this->headerNames[$normalized]];
    }

    public function getHeaderLine(string $name): string
    {
        return implode(', ', $this->getHeader($name));
    }

    /**
     * @param string|string[] $value
     */
    public function withHeader(string $name, $value): static
    {
        $this->assertValidHeaderName($name);
        $values = $this->normalizeHeaderValues($value);
        $normalized = strtolower($name);

        $clone = clone $this;
        if (isset($clone->headerNames[$normalized])) {
            unset($clone->headers[$clone->headerNames[$normalized]]);
        }

        $clone->headerNames[$normalized] = $name;
        $clone->headers[$name] = $values;

        return $clone;
    }

    /**
     * @param string|string[] $value
     */
    public function withAddedHeader(string $name, $value): static
    {
        $this->assertValidHeaderName($name);
        $values = $this->normalizeHeaderValues($value);
        $normalized = strtolower($name);

        $clone = clone $this;
        if (isset($clone->headerNames[$normalized])) {
            $existingName = $clone->headerNames[$normalized];
            $clone->headers[$existingName] = array_merge($clone->headers[$existingName], $values);
        } else {
            $clone->headerNames[$normalized] = $name;
            $clone->headers[$name] = $values;
        }

        return $clone;
    }

    public function withoutHeader(string $name): static
    {
        $normalized = strtolower($name);
        if (!isset($this->headerNames[$normalized])) {
            return $this;
        }

        $clone = clone $this;
        unset($clone->headers[$clone->headerNames[$normalized]], $clone->headerNames[$normalized]);

        return $clone;
    }

    public function getBody(): StreamInterface
    {
        return $this->body;
    }

    public function withBody(StreamInterface $body): static
    {
        if ($body === $this->body) {
            return $this;
        }

        $clone = clone $this;
        $clone->body = $body;

        return $clone;
    }

    private function assertValidHeaderName(string $name): void
    {
        if ($name === '' || preg_match('/^[a-zA-Z0-9\'`#$%&*+.^_|~!-]+$/', $name) !== 1) {
            throw new InvalidArgumentException(sprintf('Invalid HTTP header name "%s".', $name));
        }
    }

    /**
     * @param mixed $value
     * @return list<string>
     */
    private function normalizeHeaderValues(mixed $value): array
    {
        if (is_string($value)) {
            return [trim($value, " \t")];
        }

        if (!is_array($value) || $value === []) {
            throw new InvalidArgumentException('Header value must be a string or a non-empty list of strings.');
        }

        $result = [];
        foreach ($value as $item) {
            if (!is_string($item)) {
                throw new InvalidArgumentException('Every header value must be a string.');
            }
            $result[] = trim($item, " \t");
        }

        return $result;
    }
}
