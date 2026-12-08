<?php

declare(strict_types=1);

namespace Psr0\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr0\Examples\Psr0PathResolver;

final class Psr0PathResolverTest extends TestCase
{
    #[DataProvider('officialSpecExamplesProvider')]
    public function testResolvesOfficialPsr0SpecExamples(string $fqcn, string $expectedPath): void
    {
        $resolver = new Psr0PathResolver();

        self::assertSame($expectedPath, $resolver->resolveRelativePath($fqcn));
    }

    /**
     * Exemplos oficiais citados na especificação PSR-0.
     *
     * @return array<string, array{string, string}>
     */
    public static function officialSpecExamplesProvider(): array
    {
        return [
            'doctrine example' => [
                '\\Doctrine\\Common\\IsolatedClassLoader',
                'Doctrine/Common/IsolatedClassLoader.php',
            ],
            'symfony example' => [
                '\\Symfony\\Core\\Request',
                'Symfony/Core/Request.php',
            ],
            'zend example' => [
                '\\Zend\\Acl',
                'Zend/Acl.php',
            ],
            'underscore in class name' => [
                '\\namespace\\package\\Class_Name',
                'namespace/package/Class/Name.php',
            ],
            'underscore in namespace is preserved' => [
                '\\namespace\\package_name\\Class_Name',
                'namespace/package_name/Class/Name.php',
            ],
        ];
    }
}
