<?php

declare(strict_types=1);

namespace Psr11\Tests;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr11\Examples\MailerInterface;
use Psr11\Examples\SmtpMailer;
use Psr11\Examples\UserRegistrationService;
use Psr11\Implementations\AutowiringContainer;
use Psr11\Implementations\SimpleContainer;
use stdClass;

final class Psr11ContainerTest extends TestCase
{
    public function testSimpleContainerSharesSingletonsAndCreatesFreshFactoryInstances(): void
    {
        $container = new SimpleContainer();
        $container->set('shared', static fn (): stdClass => new stdClass());
        $container->factory('transient', static fn (): stdClass => new stdClass());

        self::assertInstanceOf(ContainerInterface::class, $container);
        self::assertTrue($container->has('shared'));
        self::assertFalse($container->has('missing'));

        self::assertSame($container->get('shared'), $container->get('shared'));
        self::assertNotSame($container->get('transient'), $container->get('transient'));
    }

    public function testThrowsNotFoundExceptionForMissingEntry(): void
    {
        $container = new SimpleContainer();

        $this->expectException(NotFoundExceptionInterface::class);

        $container->get('unknown.service');
    }

    public function testDetectsCircularDependenciesWithContainerException(): void
    {
        $container = new SimpleContainer();
        $container->set('service.a', static fn (ContainerInterface $c): mixed => $c->get('service.b'));
        $container->set('service.b', static fn (ContainerInterface $c): mixed => $c->get('service.a'));

        $this->expectException(ContainerExceptionInterface::class);

        $container->get('service.a');
    }

    public function testAutowiringContainerResolvesConcreteDependenciesAutomatically(): void
    {
        $container = new AutowiringContainer();
        $container->set(MailerInterface::class, static fn (): MailerInterface => new SmtpMailer('smtp.test'));

        self::assertTrue($container->has(UserRegistrationService::class));

        /** @var UserRegistrationService $service */
        $service = $container->get(UserRegistrationService::class);

        self::assertStringContainsString('[SMTP smtp.test]', $service->register('Ana', 'ana@test.local'));
    }
}
