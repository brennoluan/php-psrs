<?php

declare(strict_types=1);

namespace Psr11\Implementations;

use ReflectionClass;
use ReflectionNamedType;
use ReflectionParameter;

/**
 * Container PSR-11 com resolução automática (autowiring) baseada em Reflection.
 */
final class AutowiringContainer extends SimpleContainer
{
    /** @var array<string, bool> */
    private array $autowiringStack = [];

    public function has(string $id): bool
    {
        if (parent::has($id)) {
            return true;
        }

        if (!class_exists($id)) {
            return false;
        }

        return (new ReflectionClass($id))->isInstantiable();
    }

    public function get(string $id): mixed
    {
        if (parent::has($id)) {
            return parent::get($id);
        }

        if (!class_exists($id)) {
            throw ServiceNotFoundException::forId($id);
        }

        return $this->autowire($id);
    }

    /**
     * @param class-string $className
     */
    private function autowire(string $className): object
    {
        if (isset($this->autowiringStack[$className])) {
            throw new ContainerException(
                sprintf('Circular dependency detected while autowiring "%s".', $className),
            );
        }

        $reflection = new ReflectionClass($className);
        if (!$reflection->isInstantiable()) {
            throw new ContainerException(sprintf('Class "%s" is not instantiable.', $className));
        }

        $this->autowiringStack[$className] = true;

        try {
            $constructor = $reflection->getConstructor();
            if ($constructor === null) {
                $instance = $reflection->newInstance();
            } else {
                $arguments = [];
                foreach ($constructor->getParameters() as $parameter) {
                    $arguments[] = $this->resolveParameter($className, $parameter);
                }

                $instance = $reflection->newInstanceArgs($arguments);
            }

            $this->instance($className, $instance);

            return $instance;
        } finally {
            unset($this->autowiringStack[$className]);
        }
    }

    private function resolveParameter(string $className, ReflectionParameter $parameter): mixed
    {
        $type = $parameter->getType();

        if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
            $dependencyId = $type->getName();

            if ($this->has($dependencyId)) {
                return $this->get($dependencyId);
            }
        }

        if ($parameter->isDefaultValueAvailable()) {
            return $parameter->getDefaultValue();
        }

        throw new ContainerException(
            sprintf(
                'Cannot resolve parameter "$%s" of "%s::__construct()".',
                $parameter->getName(),
                $className,
            ),
        );
    }
}
