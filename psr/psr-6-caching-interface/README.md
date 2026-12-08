# PSR-6: Caching Interface

## 1. Identificação e Nome Oficial

- **Número:** PSR-6
- **Nome Oficial:** Caching Interface

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Dezembro de 2015 / Março de 2016 (`psr/cache` v1.0.0 publicada em 2015-12-11; v3.0.0 em 2021-02-03)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-6/](https://www.php-fig.org/psr/psr-6/)
- Meta Document: [https://www.php-fig.org/psr/psr-6/meta/](https://www.php-fig.org/psr/psr-6/meta/)
- Pacote Oficial: [`psr/cache`](https://packagist.org/packages/psr/cache) (`^3.0`)

## 5. Qual Problema Resolve

Fornece uma interface rica e interoperável para sistemas de cache orientados a **pools e itens**, resolvendo ambiguidades clássicas de caches chave-valor (como distinguir um valor `null` cacheado de um *cache miss*), além de suportar persistência diferida em lote (`saveDeferred`/`commit`).

## 6. Por que Esse Padrão Foi Criado

Cada biblioteca de cache PHP (Doctrine Cache, Zend Cache, Stash, Symfony Cache) expunha APIs incompatíveis para TTL, invalidação e operações em lote. A PSR-6 criou um modelo robusto baseado em objetos `CacheItemInterface` gerenciados por `CacheItemPoolInterface`.

## 7. Conceitos Fundamentais

1. **Pool (`CacheItemPoolInterface`):** gerencia uma coleção de itens, buscando, salvando, enfileirando e removendo entradas.
2. **Item (`CacheItemInterface`):** encapsula chave, valor, status de acerto (`isHit()`) e política de expiração (`expiresAt`, `expiresAfter`).
3. **Distinção exata entre `null` e *miss*:** `$item->isHit()` permite armazenar `null` legitimamente no cache (útil contra *cache penetration*).
4. **Persistência diferida (*deferred*):** `saveDeferred()` acumula gravações e `commit()` efetiva todas de uma vez (reduzindo *round-trips* em Redis/Memcached).
5. **Caracteres reservados em chaves:** chaves NÃO PODEM conter `{}()/\@:` — violações DEVEM lançar `Psr\Cache\InvalidArgumentException`.

## 8. Interfaces e Contratos Envolvidos

Fornecidos pelo pacote oficial **`psr/cache:^3.0`**:

- `Psr\Cache\CacheItemPoolInterface`
- `Psr\Cache\CacheItemInterface`
- `Psr\Cache\CacheException` (estende `\Throwable`)
- `Psr\Cache\InvalidArgumentException` (estende `CacheException`)

## 9. Explicação Detalhada dos Métodos

### `CacheItemInterface`
- `getKey(): string` — retorna a chave do item.
- `get(): mixed` — retorna o valor armazenado ou `null` caso `isHit()` seja `false`.
- `isHit(): bool` — indica se o item foi encontrado válido no pool.
- `set(mixed $value): static` — define o valor a ser persistido.
- `expiresAt(?\DateTimeInterface $expiration): static` — define data/hora absoluta de expiração.
- `expiresAfter(int|\DateInterval|null $time): static` — define TTL relativo (em segundos ou `DateInterval`).

### `CacheItemPoolInterface`
- `getItem(string $key): CacheItemInterface` — sempre retorna um `CacheItemInterface` (mesmo em *miss*).
- `getItems(array $keys = []): iterable` — busca em lote indexada por chave.
- `hasItem(string $key): bool` — verifica existência rápida no pool.
- `save(CacheItemInterface $item): bool` — persiste imediatamente.
- `saveDeferred(CacheItemInterface $item): bool` — marca item para persistência em lote.
- `commit(): bool` — efetiva todos os itens diferidos.
- `deleteItem(string $key): bool`, `deleteItems(array $keys): bool`, `clear(): bool` — remoção individual, em lote ou total.

## 10. Exemplos Práticos

- **Implementações didáticas:** [`CacheItem`](src/Implementations/CacheItem.php) e [`InMemoryCachePool`](src/Implementations/InMemoryCachePool.php).
- **Básico:** [`examples/basic/in_memory_pool.php`](examples/basic/in_memory_pool.php) — leitura, verificação `isHit()` e gravação com TTL.
- **Intermediário:** [`examples/intermediate/deferred_batch_cache.php`](examples/intermediate/deferred_batch_cache.php) — gravação diferida em lote (`saveDeferred` + `commit`) e leitura com `getItems()`.
- **Avançado:** [`examples/advanced/catalog_repository_cache.php`](examples/advanced/catalog_repository_cache.php) — [`CachedProductCatalog`](src/Examples/CachedProductCatalog.php) evitando *cache penetration* ao cachear `null` com `isHit()`.

## 11. Casos de Uso Reais

- Cache de metadados de ORM, catálogos de produtos, sessões e resultados de consultas custosas.
- Aquecimento (*cache warming*) em lote usando `saveDeferred()` + `commit()`.

## 12. Boas Práticas

- Sempre verifique `$item->isHit()` antes de confiar no retorno de `$item->get()`.
- Use `saveDeferred()` + `commit()` ao gravar dezenas/centenas de chaves em um único fluxo.
- Evite caracteres reservados (`:` é o erro mais frequente!) — prefira pontos `.` ou sublinhados `_` como separadores de namespace (ex.: `product.SKU-100`).

## 13. Erros Comuns

- Usar `:` em chaves de cache (`user:42`), violando diretamente a lista de caracteres reservados da PSR-6 (`{}()/\@:`).
- Verificar `if ($item->get() !== null)` em vez de `if ($item->isHit())`.
- Esquecer de chamar `$pool->save($item)` após `$item->set(...)`.

## 14. Quando Utilizar

- Quando precisar diferenciar `null` de *miss*, gravar em lote (`saveDeferred`/`commit`) ou integrar com bibliotecas que exigem `CacheItemPoolInterface` (como Symfony Cache e Doctrine).

## 15. Quando Não Utilizar

- Quando um simples `get($key, $default)` / `set($key, $value, $ttl)` atender sem necessidade de objetos `CacheItem` — nesse caso, avalie a **[PSR-16 (Simple Cache)](../psr-16-simple-cache/README.md)**.

## 16. Relação com Outras PSRs

- **[PSR-16](../psr-16-simple-cache/README.md):** alternativa mais enxuta de cache chave-valor (e facilmente adaptável sobre um pool PSR-6 — veja nosso exemplo em `examples/integration/psr-6-psr-16-cache-bridge/`).
- **[PSR-20](../psr-20-clock/README.md):** usada no nosso `InMemoryCachePool` para expiração determinística em testes.

## 17. Bibliotecas e Implementações Conhecidas

- **Symfony Cache** (`symfony/cache` — Redis, APCu, Memcached, Filesystem, PDO, Chain).
- **PHP Cache** (`cache/redis-adapter`, `cache/filesystem-adapter`).
- **Stash** (`tedivm/stash`).

## 18. Como Executar os Exemplos

```bash
composer run psr-6:basic
composer run psr-6:intermediate
composer run psr-6:advanced
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-6-caching-interface/tests
```
