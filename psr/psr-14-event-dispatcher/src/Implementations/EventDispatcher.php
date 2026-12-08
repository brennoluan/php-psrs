<?php

declare(strict_types=1);

namespace Psr14\Implementations;

use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\EventDispatcher\ListenerProviderInterface;
use Psr\EventDispatcher\StoppableEventInterface;

/**
 * Implementação estrita da PSR-14 (Psr\EventDispatcher\EventDispatcherInterface).
 *
 * Regras da especificação atendidas:
 * - Chama os listeners na ordem fornecida pelo ListenerProviderInterface;
 * - Verifica StoppableEventInterface::isPropagationStopped() ANTES de cada listener;
 * - Não captura exceções lançadas por listeners (propaga imediatamente);
 * - Retorna exatamente o mesmo objeto de evento recebido.
 */
final readonly class EventDispatcher implements EventDispatcherInterface
{
    public function __construct(
        private ListenerProviderInterface $listenerProvider,
    ) {
    }

    /**
     * @template TEvent of object
     * @param TEvent $event
     * @return TEvent
     */
    public function dispatch(object $event): object
    {
        if ($event instanceof StoppableEventInterface && $event->isPropagationStopped()) {
            return $event;
        }

        foreach ($this->listenerProvider->getListenersForEvent($event) as $listener) {
            if ($event instanceof StoppableEventInterface && $event->isPropagationStopped()) {
                break;
            }

            if (is_callable($listener)) {
                $listener($event);
            }
        }

        return $event;
    }
}
