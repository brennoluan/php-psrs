<?php

declare(strict_types=1);

namespace Psr13\Implementations;

use Psr\Link\EvolvableLinkInterface;
use Stringable;

/**
 * Implementação imutável didática de EvolvableLinkInterface (PSR-13).
 */
final class Link implements EvolvableLinkInterface
{
    private string $href;

    /** @var array<string, bool> */
    private array $rels = [];

    /** @var array<string, string|Stringable|int|float|bool|array<mixed>> */
    private array $attributes = [];

    /**
     * @param array<string, string|Stringable|int|float|bool|array<mixed>> $attributes
     */
    public function __construct(
        string $rel = '',
        string|Stringable $href = '',
        array $attributes = [],
    ) {
        $this->href = (string) $href;
        if ($rel !== '') {
            $this->rels[$rel] = true;
        }
        $this->attributes = $attributes;
    }

    public function getHref(): string
    {
        return $this->href;
    }

    public function isTemplated(): bool
    {
        return str_contains($this->href, '{') && str_contains($this->href, '}');
    }

    /**
     * @return list<string>
     */
    public function getRels(): array
    {
        return array_keys($this->rels);
    }

    /**
     * @return array<string, string|Stringable|int|float|bool|array<mixed>>
     */
    public function getAttributes(): array
    {
        return $this->attributes;
    }

    public function withHref(string|Stringable $href): static
    {
        $clone = clone $this;
        $clone->href = (string) $href;

        return $clone;
    }

    public function withRel(string $rel): static
    {
        $clone = clone $this;
        $clone->rels[$rel] = true;

        return $clone;
    }

    public function withoutRel(string $rel): static
    {
        $clone = clone $this;
        unset($clone->rels[$rel]);

        return $clone;
    }

    /**
     * @param string|Stringable|int|float|bool|array<mixed> $value
     */
    public function withAttribute(string $attribute, string|Stringable|int|float|bool|array $value): static
    {
        $clone = clone $this;
        $clone->attributes[$attribute] = $value;

        return $clone;
    }

    public function withoutAttribute(string $attribute): static
    {
        $clone = clone $this;
        unset($clone->attributes[$attribute]);

        return $clone;
    }
}
