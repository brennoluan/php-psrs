# Integração: PSR-3 (Logger) + PSR-11 (Container)

## Responsabilidades Individuais

- **PSR-11 (`ContainerInterface`):** resolve e compartilha a instância de `Psr\Log\LoggerInterface` na camada de bootstrap (*Composition Root*).
- **PSR-3 (`LoggerInterface`):** permite que `AuthenticationService` registre eventos de segurança sem conhecer a implementação concreta do logger nem o container.

## Como Executar

```bash
composer run integration:logger-container
```
