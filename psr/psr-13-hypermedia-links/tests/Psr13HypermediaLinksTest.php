<?php

declare(strict_types=1);

namespace Psr13\Tests;

use PHPUnit\Framework\TestCase;
use Psr\Link\EvolvableLinkInterface;
use Psr\Link\EvolvableLinkProviderInterface;
use Psr13\Examples\LinkHeaderSerializer;
use Psr13\Implementations\GenericLinkProvider;
use Psr13\Implementations\Link;

final class Psr13HypermediaLinksTest extends TestCase
{
    public function testLinkIsImmutableAndDetectsUriTemplates(): void
    {
        $base = new Link('self', '/users/10');
        self::assertInstanceOf(EvolvableLinkInterface::class, $base);
        self::assertFalse($base->isTemplated());

        $templated = $base
            ->withHref('/users/{id}')
            ->withRel('search')
            ->withAttribute('title', 'Find user')
            ->withoutRel('self');

        self::assertSame('/users/10', $base->getHref());
        self::assertSame(['self'], $base->getRels());

        self::assertTrue($templated->isTemplated());
        self::assertSame(['search'], $templated->getRels());
        self::assertSame(['title' => 'Find user'], $templated->getAttributes());
    }

    public function testProviderFiltersLinksByRelAndSerializesToHeaderAndHal(): void
    {
        $self = new Link('self', '/orders/1');
        $next = (new Link('next', '/orders?page=2'))->withAttribute('type', 'application/json');

        $provider = (new GenericLinkProvider([$self]))->withLink($next);

        self::assertInstanceOf(EvolvableLinkProviderInterface::class, $provider);
        self::assertCount(2, iterator_to_array($provider->getLinks()));
        self::assertCount(1, iterator_to_array($provider->getLinksByRel('next')));

        $serializer = new LinkHeaderSerializer();
        self::assertSame(
            '</orders/1>; rel="self", </orders?page=2>; rel="next"; type="application/json"',
            $serializer->toHttpHeader($provider),
        );

        $hal = $serializer->toHalLinks($provider);
        self::assertSame('/orders/1', $hal['self']['href']);
        self::assertSame('application/json', $hal['next']['type']);

        $reduced = $provider->withoutLink($next);
        self::assertCount(1, iterator_to_array($reduced->getLinks()));
    }
}
