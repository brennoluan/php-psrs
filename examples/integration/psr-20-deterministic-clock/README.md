# Integração: PSR-20 (Clock) + PSR-6 + PSR-16 (Expiração Determinística)

## Responsabilidades Individuais

- **PSR-20 (`ClockInterface`):** fonte única e determinística de tempo (`FrozenClock`), eliminando `sleep()` em testes de expiração.
- **PSR-6 e PSR-16:** ambos consomem a mesma instância de `ClockInterface` para controlar TTLs de forma sincronizada.

## Como Executar

```bash
composer run integration:clock
```
