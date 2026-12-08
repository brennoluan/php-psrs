<?php

declare(strict_types=1);

namespace Psr14\Implementations;

use Closure;
use Psr\EventDispatcher\ListenerProviderInterface;

/**
 * Provedor de listeners PSR-14 com suporte a hierarquia de tipos (classes/interfaces)
 * e ordenação por prioridade (maior prioridade executa primeiro).
 */
final class PrioritizedListenerProvider implements ListenerProviderInterface
{
    /**
     * @var list<array{eventType: class-string, listener: Closure(object): void, priority: int, order: int}>
     */
    private array $entries = [];

    private int $sequence = 0;

    /**
     * @template TEvent of object
     * @param class-string<TEvent> $eventType
     * @param callable(TEvent): void $listener
     */
    public function addListener(string $eventType, callable $listener, int $priority = 0): void
    {
        /** @var Closure(object): void $wrapped */
        $wrapped = static function (object $event) use ($listener): void {
            /** @var TEvent $event */
            $listener($event);
        };

        $this->entries[] = [
            'eventType' => $eventType,
            'listener' => $wrapped,
            'priority' => $priority,
            'order' => $this->sequence++,
        ];
    }

    /**
     * @return iterable<callable(object): void>
     */
    public function getListenersForEvent(object $event): iterable
    {
        $matched = array_values(array_filter(
            $this->entries,
            static fn (array $entry): bool => $event instanceof $entry['eventType'],
        ));

        usort(
            $matched,
            static fn (array $a, array $b): int => ($b['priority'] <=> $a['priority']) ?: ($a['order'] <=> $b['order']),
        );

        foreach ($matched as $entry) {
            yield $entry['listener'];
        }
    }
}
