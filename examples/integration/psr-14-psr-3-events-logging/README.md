# Integração: PSR-14 (Event Dispatcher) + PSR-3 (Logger)

## Responsabilidades Individuais

- **PSR-14 (`EventDispatcherInterface`, `ListenerProviderInterface`):** desacopla a emissão de eventos de domínio dos efeitos colaterais.
- **PSR-3 (`LoggerInterface`):** um listener de auditoria dedicado observa todos os eventos que implementam `AuditTrailEventInterface` e os registra de forma estruturada.

## Como Executar

```bash
composer run integration:events-logging
```
