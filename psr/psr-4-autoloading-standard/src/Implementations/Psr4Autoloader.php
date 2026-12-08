<?php

declare(strict_types=1);

namespace Psr4\Implementations;

/**
 * Implementação didática de um autoloader compatível com a PSR-4.
 *
 * Em produção, utilize o autoloader gerado pelo Composer (`composer dump-autoload -o`).
 * Conforme a especificação PSR-4, implementações de autoloader NÃO DEVEM lançar exceções,
 * NÃO DEVEM disparar erros de nenhum nível e NÃO DEVEM retornar valor ao serem chamadas pelo SPL.
 */
final class Psr4Autoloader
{
    /**
     * Mapa de prefixos de namespace para listas de diretórios base.
     *
     * @var array<string, list<string>>
     */
    private array $prefixes = [];

    private bool $registered = false;

    public function addNamespace(string $prefix, string $baseDirectory, bool $prepend = false): void
    {
        $normalizedPrefix = trim($prefix, '\\') . '\\';
        $normalizedBaseDir = rtrim($baseDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

        if (!isset($this->prefixes[$normalizedPrefix])) {
            $this->prefixes[$normalizedPrefix] = [];
        }

        if ($prepend) {
            array_unshift($this->prefixes[$normalizedPrefix], $normalizedBaseDir);
        } else {
            $this->prefixes[$normalizedPrefix][] = $normalizedBaseDir;
        }
    }

    public function register(): void
    {
        if ($this->registered) {
            return;
        }

        spl_autoload_register([$this, 'loadClass']);
        $this->registered = true;
    }

    public function unregister(): void
    {
        if (!$this->registered) {
            return;
        }

        spl_autoload_unregister([$this, 'loadClass']);
        $this->registered = false;
    }

    /**
     * Resolve o caminho do arquivo físico correspondente ao FQCN, ou null se não existir.
     */
    public function resolveFilePath(string $class): ?string
    {
        $prefix = ltrim($class, '\\');

        while (false !== ($pos = strrpos($prefix, '\\'))) {
            $currentPrefix = substr($prefix, 0, $pos + 1);
            $relativeClass = substr(ltrim($class, '\\'), $pos + 1);

            $mappedFile = $this->findMappedFile($currentPrefix, $relativeClass);
            if ($mappedFile !== null) {
                return $mappedFile;
            }

            $prefix = rtrim($currentPrefix, '\\');
        }

        return null;
    }

    /**
     * Callback registrado em spl_autoload_register (retorno void conforme PSR-4).
     */
    public function loadClass(string $class): void
    {
        $file = $this->resolveFilePath($class);
        if ($file !== null && is_file($file)) {
            require_once $file;
        }
    }

    private function findMappedFile(string $prefix, string $relativeClass): ?string
    {
        if (!isset($this->prefixes[$prefix])) {
            return null;
        }

        foreach ($this->prefixes[$prefix] as $baseDir) {
            $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
            if (is_file($file)) {
                return $file;
            }
        }

        return null;
    }
}
