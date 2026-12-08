# PSR-16: Simple Cache

## 1. Identificação e Nome Oficial

- **Número:** PSR-16
- **Nome Oficial:** Common Interface for Caching Libraries (Simple Cache)

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Janeiro de 2017 (`psr/simple-cache` v1.0.0 publicada em 2017-01-02; v3.0.0 em 2021-10-29)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-16/](https://www.php-fig.org/psr/psr-16/)
- Meta Document: [https://www.php-fig.org/psr/psr-16/meta/](https://www.php-fig.org/psr/psr-16/meta/)
- Pacote Oficial: [`psr/simple-cache`](https://packagist.org/packages/psr/simple-cache) (`^3.0`)

## 5. Qual Problema Resolve

Oferece uma interface chave-valor minimalista e direta (`get`, `set`, `delete`, `clear`, `has` e operações múltiplas) para casos comuns de cache em que o modelo de pools e itens da PSR-6 adiciona verbosidade desnecessária.

## 6. Por que Esse Padrão Foi Criado

Após a aprovação da PSR-6, muitos desenvolvedores e bibliotecas demandavam um contrato mais direto para cenários simples de leitura/gravação chave-valor sem precisar manipular `CacheItemInterface` em toda chamada. A PSR-16 nasceu como complemento ergonômico — não como substituta — da PSR-6.

## 7. Conceitos Fundamentais

1. **API direta chave-valor:** `get($key, $default)` retorna o valor armazenado ou `$default` em caso de ausência/expiração.
2. **TTL negativo ou zero:** passar `$ttl <= 0` para `set()` ou `setMultiple()` DEVE remover o item imediatamente do cache.
3. **Caracteres reservados:** as mesmas restrições da PSR-6 se aplicam (`{}()/\@:`), lançando `Psr\SimpleCache\InvalidArgumentException`.
4. **Operações em lote:** `getMultiple()`, `setMultiple()` e `deleteMultiple()` aceitam qualquer `iterable`.
5. **Atenção ao `has()`:** a especificação alerta para *race conditions* entre `has()` e `get()` em sistemas concorrentes — prefira chamar `get()` com um valor sentinela.

## 8. Interfaces e Contratos Envolvidos

Fornecidos pelo pacote oficial **`psr/simple-cache:^3.0`**:

- `Psr\SimpleCache\CacheInterface`
- `Psr\SimpleCache\CacheException` (estende `\Throwable`)
- `Psr\SimpleCache\InvalidArgumentException` (estende `CacheException`)

## 9. Explicação Detalhada dos Métodos

Em `Psr\SimpleCache\CacheInterface`:

- `get(string $key, mixed $default = null): mixed` — recupera um valor ou retorna `$default`.
- `set(string $key, mixed $value, null|int|\DateInterval $ttl = null): bool` — armazena um valor com TTL opcional.
- `delete(string $key): bool` — remove uma chave específica.
- `clear(): bool` — apaga todas as chaves do cache.
- `getMultiple(iterable $keys, mixed $default = null): iterable` — busca várias chaves em uma chamada.
- `setMultiple(iterable $values, null|int|\DateInterval $ttl = null): bool` — grava várias chaves com o mesmo TTL.
- `deleteMultiple(iterable $keys): bool` — remove várias chaves em uma chamada.
- `has(string $key): bool` — indica se a chave existe e não expirou.

## 10. Exemplos Práticos

- **Implementações didáticas:** [`InMemorySimpleCache`](src/Implementations/InMemorySimpleCache.php) e [`FileSimpleCache`](src/Implementations/FileSimpleCache.php).
- **Básico:** [`examples/basic/simple_key_value_cache.php`](examples/basic/simple_key_value_cache.php) — `set`, `setMultiple` e `getMultiple` com valor *default*.
- **Intermediário:** [`examples/intermediate/rate_limiter_cache.php`](examples/intermediate/rate_limiter_cache.php) — [`ApiRateLimiter`](src/Examples/ApiRateLimiter.php) controlando requisições por cliente.
- **Avançado:** [`examples/advanced/file_and_memory_cache.php`](examples/advanced/file_and_memory_cache.php) — substituição de `InMemorySimpleCache` por `FileSimpleCache` sem alterar `ApiRateLimiter`.

## 11. Casos de Uso Reais

- *Feature flags*, configurações em cache, *rate limiting* simples, cache de respostas HTTP de terceiros e resultados de cálculos.

## 12. Boas Práticas

- Use um valor sentinela privado (ex.: `$missing = new \stdClass()`) quando precisar distinguir um `null` armazenado de um *miss* com `get()`.
- Prefira `getMultiple()`/`setMultiple()` ao manipular várias chaves relacionadas.
- Higienize chaves vindas de entrada externa para remover caracteres reservados (`{}()/\@:`).

## 13. Erros Comuns

- Usar `if ($cache->has($k)) { $v = $cache->get($k); }` em ambientes concorrentes (o item pode expirar entre as duas chamadas).
- Usar `:` como separador de namespace em chaves (`session:123`).
- Ignorar que TTL `0` na PSR-16 significa **remover o item**, e não "nunca expirar" (para nunca expirar, passe `null`).

## 14. Quando Utilizar

- Em cenários diretos de chave-valor onde simplicidade e legibilidade são prioridade.

## 15. Quando Não Utilizar

- Quando você precisa de persistência em lote transacional (`saveDeferred`/`commit`), prevenção nativa de *cache stampede* ou distinção explícita de `isHit()` — prefira a **[PSR-6](../psr-6-caching-interface/README.md)**.

## 16. Relação com Outras PSRs

- **[PSR-6](../psr-6-caching-interface/README.md):** padrão complementar mais rico (veja o adaptador ponte em `examples/integration/psr-6-psr-16-cache-bridge/`).
- **[PSR-20](../psr-20-clock/README.md):** usada para testes determinísticos de expiração de TTL.

## 17. Bibliotecas e Implementações Conhecidas

- **Symfony Cache (`Psr16Cache`)** (`symfony/cache`)
- **Laravel Cache** (`illuminate/cache` implementa `Psr\SimpleCache\CacheInterface`)
- **Yiisoft Cache** (`yiisoft/cache`)

## 18. Como Executar os Exemplos

```bash
composer run psr-16:basic
composer run psr-16:intermediate
composer run psr-16:advanced
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-16-simple-cache/tests
```
