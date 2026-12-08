<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr0\Examples\Psr0PathResolver;

$resolver = new Psr0PathResolver();

$samples = [
    '\\Doctrine\\Common\\IsolatedClassLoader',
    '\\Symfony\\Core\\Request',
    '\\Zend\\Acl',
    '\\namespace\\package\\Class_Name',
    '\\namespace\\package_name\\Class_Name',
];

echo "=== Demonstração histórica da resolução de caminhos PSR-0 ===\n";
echo "(Aviso: PSR-0 está Deprecated desde 2014-10-21; utilize PSR-4 em projetos modernos)\n\n";

foreach ($samples as $fqcn) {
    $relativePath = $resolver->resolveRelativePath($fqcn);
    echo sprintf("%-40s => %s\n", $fqcn, $relativePath);
}
