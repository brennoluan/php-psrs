<?php

declare(strict_types=1);

namespace Psr13\Implementations;

use Psr\Link\EvolvableLinkProviderInterface;
use Psr\Link\LinkInterface;

/**
 * Coleção imutável de links hipermídia aderente à PSR-13 (EvolvableLinkProviderInterface).
 */
final class GenericLinkProvider implements EvolvableLinkProviderInterface
{
    /** @var array<int, LinkInterface> */
    private array $links = [];

    /**
     * @param iterable<LinkInterface> $links
     */
    public function __construct(iterable $links = [])
    {
        foreach ($links as $link) {
            $this->links[spl_object_id($link)] = $link;
        }
    }

    /**
     * @return list<LinkInterface>
     */
    public function getLinks(): iterable
    {
        return array_values($this->links);
    }

    /**
     * @return list<LinkInterface>
     */
    public function getLinksByRel(string $rel): iterable
    {
        $matched = [];

        foreach ($this->links as $link) {
            if (in_array($rel, $link->getRels(), true)) {
                $matched[] = $link;
            }
        }

        return $matched;
    }

    public function withLink(LinkInterface $link): static
    {
        $clone = clone $this;
        $clone->links[spl_object_id($link)] = $link;

        return $clone;
    }

    public function withoutLink(LinkInterface $link): static
    {
        $clone = clone $this;
        unset($clone->links[spl_object_id($link)]);

        return $clone;
    }
}
