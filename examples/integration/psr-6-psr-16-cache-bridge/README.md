# Integração: PSR-6 (Cache Pool) + PSR-16 (Simple Cache Bridge)

## Responsabilidades Individuais

- **PSR-6 (`CacheItemPoolInterface`):** camada de armazenamento rica com pools, `CacheItemInterface` e persistência diferida (`saveDeferred`/`commit`).
- **PSR-16 (`CacheInterface`):** fachada chave-valor ergonômica consumida por serviços mais simples (como `ApiRateLimiter`).
- **`Psr6ToPsr16CacheAdapter`:** aplica o *Adapter Pattern* para expor qualquer pool PSR-6 como um cache PSR-16 compartilhando o mesmo armazenamento subjacente.

## Como Executar

```bash
composer run integration:cache-bridge
```
