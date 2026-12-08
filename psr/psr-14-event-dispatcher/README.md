# PSR-14: Event Dispatcher

## 1. Identificação e Nome Oficial

- **Número:** PSR-14
- **Nome Oficial:** Event Dispatcher

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Março de 2019 (`psr/event-dispatcher` v1.0.0 publicada em 2019-01-08)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-14/](https://www.php-fig.org/psr/psr-14/)
- Meta Document: [https://www.php-fig.org/psr/psr-14/meta/](https://www.php-fig.org/psr/psr-14/meta/)
- Pacote Oficial: [`psr/event-dispatcher`](https://packagist.org/packages/psr/event-dispatcher) (`^1.0`)

## 5. Qual Problema Resolve

Padroniza a comunicação desacoplada orientada a eventos em PHP, separando quem **emite** um evento (Emitter), quem **encaminha** (Dispatcher), quem **fornece os interessados** (Listener Provider) e quem **reage** ao evento (Listeners).

## 6. Por que Esse Padrão Foi Criado

Sistemas de eventos anteriores dependiam de strings mágicas (`'user.registered'`) e acoplamento a classes específicas de frameworks. A PSR-14 substituiu strings por **objetos PHP fortemente tipados** (usando a própria classe/interface do evento como identificador) e dividiu explicitamente o despacho da descoberta de listeners.

## 7. Conceitos Fundamentais

1. **Eventos são objetos PHP quaisquer (`object`):** não precisam estender uma classe base nem carregar nomes em string.
2. **Separação Dispatcher vs. ListenerProvider:**
   - O **Dispatcher** apenas itera os listeners e chama cada um.
   - O **ListenerProvider** decide quais listeners correspondem ao tipo do evento (incluindo herança e interfaces) e em qual ordem.
3. **Eventos interrompíveis (`StoppableEventInterface`):** se `isPropagationStopped()` retornar `true`, o dispatcher DEVE interromper imediatamente a invocação dos demais listeners.
4. **Propagação de exceções:** o dispatcher NÃO DEVE engolir exceções lançadas por listeners.
5. **Retorno obrigatório:** `dispatch(object $event)` DEVE retornar o **mesmo objeto** recebido.

## 8. Interfaces e Contratos Envolvidos

Fornecidos pelo pacote oficial **`psr/event-dispatcher:^1.0`**:

- `Psr\EventDispatcher\EventDispatcherInterface`
- `Psr\EventDispatcher\ListenerProviderInterface`
- `Psr\EventDispatcher\StoppableEventInterface`

## 9. Explicação Detalhada dos Métodos

- `EventDispatcherInterface::dispatch(object $event): object` — entrega `$event` a todos os listeners relevantes até terminar ou até `isPropagationStopped()` tornar-se `true`, retornando `$event`.
- `ListenerProviderInterface::getListenersForEvent(object $event): iterable` — retorna um iterável de `callable` compatíveis com o tipo do evento.
- `StoppableEventInterface::isPropagationStopped(): bool` — indica se a propagação do evento foi interrompida por algum listener.

## 10. Exemplos Práticos

- **Implementações didáticas:** [`EventDispatcher`](src/Implementations/EventDispatcher.php) e [`PrioritizedListenerProvider`](src/Implementations/PrioritizedListenerProvider.php).
- **Básico:** [`examples/basic/user_registered_event.php`](examples/basic/user_registered_event.php) — despacho simples de `UserRegisteredEvent`.
- **Intermediário:** [`examples/intermediate/stoppable_order_pipeline.php`](examples/intermediate/stoppable_order_pipeline.php) — pipeline antifraude com `StoppableEventInterface`.
- **Avançado:** [`examples/advanced/prioritized_notification_system.php`](examples/advanced/prioritized_notification_system.php) — listeners polimórficos por interface (`AuditTrailEventInterface`) e prioridade.

## 11. Casos de Uso Reais

- Eventos de domínio (DDD): `OrderPaid`, `UserRegistered`, `InvoiceIssued`.
- Pontos de extensão (hooks) em bibliotecas e plataformas de plugins.
- Auditoria transversal baseada em interfaces de marcação (`AuditTrailEventInterface`).

## 12. Boas Práticas

- Modele eventos como objetos ricos com nomes no passado para notificações (`UserRegisteredEvent`) ou no presente para pipelines extensíveis (`OrderCheckoutEvent`).
- Para notificações puras, prefira propriedades `readonly` (eventos imutáveis).
- Mantenha listeners focados em uma única responsabilidade e evite efeitos colaterais lentos no fluxo síncrono (enfileire jobs pesados em background).

## 13. Erros Comuns

- Tentar usar strings como nomes de eventos (a PSR-14 usa o tipo do objeto).
- Tratar a PSR-14 como fila assíncrona (a PSR-14 é **síncrona** por definição; se precisar de assincronia, o listener envia uma mensagem para uma fila como RabbitMQ/SQS/Redis).
- Capturar e silenciar exceções dentro do `EventDispatcher::dispatch()`.

## 14. Quando Utilizar

- Para desacoplar efeitos colaterais de casos de uso (enviar e-mail, atualizar CRM, gravar auditoria, invalidar cache) ou criar arquiteturas extensíveis por plugins.

## 15. Quando Não Utilizar

- Para chamadas diretas obrigatórias que pertencem ao núcleo síncrono da regra de negócio e tornariam o fluxo obscuro se escondidas atrás de eventos.

## 16. Relação com Outras PSRs

- **[PSR-3](../psr-3-logger-interface/README.md):** listeners dedicados podem registrar eventos em logs estruturados.
- **[PSR-11](../psr-11-container-interface/README.md):** um `ListenerProvider` pode resolver listeners preguiçosamente via container.

## 17. Bibliotecas e Implementações Conhecidas

- **Symfony EventDispatcher** (`symfony/event-dispatcher`)
- **League Event** (`league/event`)
- **Crell/Tukio** (`crell/tukio` — escrita pelo editor da PSR-14, Larry Garfield)

## 18. Como Executar os Exemplos

```bash
composer run psr-14:basic
composer run psr-14:intermediate
composer run psr-14:advanced
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-14-event-dispatcher/tests
```
