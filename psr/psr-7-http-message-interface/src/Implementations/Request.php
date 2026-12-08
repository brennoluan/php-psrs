<?php

declare(strict_types=1);

namespace Psr7\Implementations;

use InvalidArgumentException;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UriInterface;

/**
 * Implementação imutável didática de RequestInterface (PSR-7).
 */
class Request extends AbstractMessage implements RequestInterface
{
    private string $method;
    private UriInterface $uri;
    private ?string $requestTarget = null;

    /**
     * @param array<string, string|list<string>> $headers
     */
    public function __construct(
        string $method,
        string|UriInterface $uri,
        array $headers = [],
        ?StreamInterface $body = null,
        string $protocolVersion = '1.1',
    ) {
        parent::__construct($headers, $body, $protocolVersion);

        $this->assertValidMethod($method);
        $this->method = $method;
        $this->uri = $uri instanceof UriInterface ? $uri : new Uri($uri);

        if (!$this->hasHeader('Host')) {
            $this->updateHostFromUri();
        }
    }

    public function getRequestTarget(): string
    {
        if ($this->requestTarget !== null) {
            return $this->requestTarget;
        }

        $target = $this->uri->getPath();
        if ($target === '') {
            $target = '/';
        }

        if ($this->uri->getQuery() !== '') {
            $target .= '?' . $this->uri->getQuery();
        }

        return $target;
    }

    public function withRequestTarget(string $requestTarget): static
    {
        if (preg_match('/\s/', $requestTarget) === 1) {
            throw new InvalidArgumentException('Request target cannot contain whitespace.');
        }

        $clone = clone $this;
        $clone->requestTarget = $requestTarget;

        return $clone;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function withMethod(string $method): static
    {
        $this->assertValidMethod($method);

        $clone = clone $this;
        $clone->method = $method;

        return $clone;
    }

    public function getUri(): UriInterface
    {
        return $this->uri;
    }

    public function withUri(UriInterface $uri, bool $preserveHost = false): static
    {
        $clone = clone $this;
        $clone->uri = $uri;

        if (!$preserveHost || !$clone->hasHeader('Host')) {
            $clone->updateHostFromUri();
        }

        return $clone;
    }

    private function updateHostFromUri(): void
    {
        $host = $this->uri->getHost();
        if ($host === '') {
            return;
        }

        $port = $this->uri->getPort();
        if ($port !== null) {
            $host .= ':' . $port;
        }

        if (isset($this->headerNames['host'])) {
            unset($this->headers[$this->headerNames['host']]);
        }

        $this->headerNames['host'] = 'Host';
        $this->headers = array_merge(['Host' => [$host]], $this->headers);
    }

    private function assertValidMethod(string $method): void
    {
        if ($method === '' || preg_match('/^[a-zA-Z]+$/', $method) !== 1) {
            throw new InvalidArgumentException(sprintf('Invalid HTTP method "%s".', $method));
        }
    }
}
