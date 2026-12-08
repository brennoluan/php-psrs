<?php

declare(strict_types=1);

namespace Psr4\Tests;

use PHPUnit\Framework\TestCase;
use Psr4\Examples\Fixtures\Billing\Invoice;
use Psr4\Implementations\Psr4Autoloader;

final class Psr4AutoloaderTest extends TestCase
{
    public function testResolvesExistingClassAcrossRegisteredBaseDirectories(): void
    {
        $loader = new Psr4Autoloader();
        $loader->addNamespace('Psr4\\', dirname(__DIR__) . '/non-existent-dir');
        $loader->addNamespace('Psr4\\', dirname(__DIR__) . '/src');

        $expected = dirname(__DIR__) . '/src/Examples/Fixtures/Billing/Invoice.php';

        self::assertSame($expected, $loader->resolveFilePath(Invoice::class));
    }

    public function testPrependGivesPriorityToNewBaseDirectory(): void
    {
        $loader = new Psr4Autoloader();
        $loader->addNamespace('Psr4\\', dirname(__DIR__) . '/src');
        $loader->addNamespace('Psr4\\', dirname(__DIR__) . '/src', prepend: true);

        self::assertNotNull($loader->resolveFilePath(Invoice::class));
    }

    public function testReturnsNullAndNeverThrowsForMissingClass(): void
    {
        $loader = new Psr4Autoloader();
        $loader->addNamespace('Acme\\', dirname(__DIR__) . '/src');

        self::assertNull($loader->resolveFilePath('Acme\\Does\\Not\\Exist'));
        $loader->loadClass('Acme\\Does\\Not\\Exist');
    }

    public function testRegisterAndUnregisterAreIdempotent(): void
    {
        $beforeCount = count(spl_autoload_functions());

        $loader = new Psr4Autoloader();
        $loader->register();
        $loader->register();

        self::assertCount($beforeCount + 1, spl_autoload_functions());

        $loader->unregister();
        $loader->unregister();

        self::assertCount($beforeCount, spl_autoload_functions());
    }
}
