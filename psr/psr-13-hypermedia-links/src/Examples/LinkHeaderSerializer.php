<?php

declare(strict_types=1);

namespace Psr13\Examples;

use Psr\Link\LinkProviderInterface;
use Stringable;

/**
 * Serializa qualquer Psr\Link\LinkProviderInterface em cabeçalho HTTP `Link` (RFC 8288)
 * ou em estrutura JSON HAL `_links`.
 */
final class LinkHeaderSerializer
{
    public function toHttpHeader(LinkProviderInterface $provider): string
    {
        $parts = [];

        foreach ($provider->getLinks() as $link) {
            $entry = sprintf('<%s>', $link->getHref());

            $rels = $link->getRels();
            if ($rels !== []) {
                $entry .= sprintf('; rel="%s"', implode(' ', $rels));
            }

            foreach ($link->getAttributes() as $name => $value) {
                if ($value === true) {
                    $entry .= '; ' . $name;
                } elseif ($value === false) {
                    continue;
                } elseif (is_array($value)) {
                    $stringValues = array_map(
                        static fn (mixed $v): string => is_scalar($v) || $v instanceof Stringable ? (string) $v : '',
                        $value,
                    );
                    $entry .= sprintf('; %s="%s"', $name, implode(' ', $stringValues));
                } elseif (is_scalar($value) || $value instanceof Stringable) {
                    $entry .= sprintf('; %s="%s"', $name, (string) $value);
                }
            }

            $parts[] = $entry;
        }

        return implode(', ', $parts);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function toHalLinks(LinkProviderInterface $provider): array
    {
        $hal = [];

        foreach ($provider->getLinks() as $link) {
            foreach ($link->getRels() as $rel) {
                $item = ['href' => $link->getHref()];
                if ($link->isTemplated()) {
                    $item['templated'] = true;
                }

                foreach ($link->getAttributes() as $key => $val) {
                    $item[$key] = $val;
                }

                $hal[$rel] = $item;
            }
        }

        return $hal;
    }
}
