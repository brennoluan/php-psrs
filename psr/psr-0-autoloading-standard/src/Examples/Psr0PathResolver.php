<?php

declare(strict_types=1);

namespace Psr0\Examples;

/**
 * Resolve o caminho relativo de arquivo segundo as regras históricas da PSR-0.
 *
 * Atenção: a PSR-0 está DEPRECATED desde 2014-10-21 e foi substituída pela PSR-4.
 * Esta classe existe apenas para fins didáticos e comparação entre PSR-0 e PSR-4.
 */
final class Psr0PathResolver
{
    public function resolveRelativePath(string $fullyQualifiedClassName): string
    {
        $className = ltrim($fullyQualifiedClassName, '\\');
        $fileName = '';
        $lastNamespacePosition = strrpos($className, '\\');

        if ($lastNamespacePosition !== false) {
            $namespace = substr($className, 0, $lastNamespacePosition);
            $className = substr($className, $lastNamespacePosition + 1);
            $fileName = str_replace('\\', DIRECTORY_SEPARATOR, $namespace) . DIRECTORY_SEPARATOR;
        }

        // Regra histórica da PSR-0: underscores no nome da classe viram separadores de diretório.
        $fileName .= str_replace('_', DIRECTORY_SEPARATOR, $className) . '.php';

        return $fileName;
    }
}
