<?php

declare(strict_types=1);

namespace Psr11\Implementations;

use Closure;
use Psr\Container\ContainerInterface;
use Throwable;

/**
 * Container didático aderente à PSR-11 com suporte a singletons, factories,
 * instâncias pré-registradas e detecção de dependências circulares.
 */
class SimpleContainer implements ContainerInterface
{
    /** @var array<string, Closure(ContainerInterface): mixed> */
    private array $definitions = [];

    /** @var array<string, bool> */
    private array $shared = [];

    /** @var array<string, mixed> */
    private array $instances = [];

    /** @var array<string, bool> */
    private array $resolving = [];

    /**
     * Registra um serviço compartilhado (singleton) construído sob demanda.
     *
     * @param callable(ContainerInterface): mixed $factory
     */
    public function set(string $id, callable $factory): void
    {
        $this->definitions[$id] = Closure::fromCallable($factory);
        $this->shared[$id] = true;
        unset($this->instances[$id]);
    }

    /**
     * Registra uma factory que cria uma nova instância a cada chamada de get().
     *
     * @param callable(ContainerInterface): mixed $factory
     */
    public function factory(string $id, callable $factory): void
    {
        $this->definitions[$id] = Closure::fromCallable($factory);
        $this->shared[$id] = false;
        unset($this->instances[$id]);
    }

    /**
     * Registra um valor ou instância pronta.
     */
    public function instance(string $id, mixed $value): void
    {
        $this->instances[$id] = $value;
        $this->shared[$id] = true;
        unset($this->definitions[$id]);
    }

    public function has(string $id): bool
    {
        return array_key_exists($id, $this->instances) || array_key_exists($id, $this->definitions);
    }

    public function get(string $id): mixed
    {
        if (array_key_exists($id, $this->instances)) {
            return $this->instances[$id];
        }

        if (!array_key_exists($id, $this->definitions)) {
            throw ServiceNotFoundException::forId($id);
        }

        if (isset($this->resolving[$id])) {
            throw new ContainerException(sprintf('Circular dependency detected while resolving "%s".', $id));
        }

        $this->resolving[$id] = true;

        try {
            $value = ($this->definitions[$id])($this);
        } catch (ContainerException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            throw new ContainerException(
                sprintf('Error while resolving "%s": %s', $id, $exception->getMessage()),
                previous: $exception,
            );
        } finally {
            unset($this->resolving[$id]);
        }

        if ($this->shared[$id] ?? true) {
            $this->instances[$id] = $value;
        }

        return $value;
    }
}
