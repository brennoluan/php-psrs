# Matriz de Compatibilidade — PHP 8.5 e Pacotes `psr/*`

Este repositório exige **PHP 8.5+** (`"php": "^8.5"`) e **Composer 2**, utilizando as versões estáveis mais recentes de cada pacote oficial publicado pelo PHP-FIG no Packagist.

## Pacotes Oficiais `psr/*` Utilizados

| PSR | Pacote Packagist | Versão Recomendada | Versão Instalada / Verificada | Requisito Mínimo do Pacote | Tipagem Nativa nas Interfaces |
| :--- | :--- | :--- | :--- | :--- | :--- |
| PSR-3 | `psr/log` | `^3.0` | `3.0.2` | `>=8.0.0` | Parâmetros (`string\|\Stringable`, `array`) e retornos (`void`) |
| PSR-6 | `psr/cache` | `^3.0` | `3.0.0` | `>=8.0.0` | Parâmetros e retornos tipados (`mixed`, `bool`, `iterable`, etc.) |
| PSR-7 | `psr/http-message` | `^2.0` | `2.0` | `^7.2 \|\| ^8.0` | Parâmetros e retornos completos em todas as 7 interfaces |
| PSR-11 | `psr/container` | `^2.0` | `2.0.2` | `>=7.4.0` | `get(string $id)` e `has(string $id): bool` |
| PSR-13 | `psr/link` | `^2.0` | `2.0.1` | `>=8.0.0` | Parâmetros e retornos completos (`string`, `array`, `bool`, `static`) |
| PSR-14 | `psr/event-dispatcher` | `^1.0` | `1.0.0` | `>=7.2.0` | `dispatch(object $event)`, `getListenersForEvent(object $event): iterable` |
| PSR-15 | `psr/http-server-handler` | `^1.0` | `1.0.2` | `>=7.0` | `handle(ServerRequestInterface $request): ResponseInterface` |
| PSR-15 | `psr/http-server-middleware` | `^1.0` | `1.0.2` | `>=7.0` | `process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface` |
| PSR-16 | `psr/simple-cache` | `^3.0` | `3.0.0` | `>=8.0.0` | Parâmetros e retornos completos (`mixed`, `bool`, `iterable`) |
| PSR-17 | `psr/http-factory` | `^1.1` | `1.1.0` | `>=7.1` | Todas as 6 factories tipadas compatíveis com `psr/http-message` `^1.0 \|\| ^2.0` |
| PSR-18 | `psr/http-client` | `^1.0` | `1.0.3` | `^7.0 \|\| ^8.0` | `sendRequest(RequestInterface $request): ResponseInterface` |
| PSR-20 | `psr/clock` | `^1.0` | `1.0.0` | `^7.0 \|\| ^8.0` | `now(): \DateTimeImmutable` |

## Notas Importantes sobre PHP 8.5 e Contratos `psr/*`

1. **Covariância e Contravariância:** ao implementar contratos `psr/*` em PHP 8.5, você nunca deve restringir tipos de parâmetros nem ampliar tipos de retorno além do contrato oficial. Por exemplo:
   - Em `psr/log:^3.0`, o método `log($level, string|\Stringable $message, array $context = []): void` mantém `$level` sem *type hint* nativo (`mixed` implícito) por decisão deliberada da especificação; sua implementação deve manter `$level` aceitando `mixed` (sem estreitar para `string`, pois violaria LSP/PHP).
   - Em `psr/cache:^3.0` e `psr/simple-cache:^3.0`, parâmetros `$ttl` aceitam `null|int|\DateInterval`.
2. **PSR-12 vs. PER Coding Style em PHP 8.5:**
   - Este projeto segue **PSR-12** estritamente via `friendsofphp/php-cs-fixer` (`@PSR12`).
   - Recursos introduzidos após a PSR-12 (como *constructor property promotion*, `readonly`, enums, *attributes* e novidades do PHP 8.5) são utilizados de forma compatível com PSR-12 e consistentes com o **PER Coding Style**.
3. **Ferramentas de Qualidade Compatíveis com PHP 8.5:**
   - **PHPUnit:** `^13.0` (`13.5.2`)
   - **PHPStan:** `^2.1` (`2.4.0`) — nível `9`
   - **PHP-CS-Fixer:** `^3.90` (`3.95.33`)

## Bibliotecas Didáticas de Referência

Para demonstrar interoperabilidade real além das nossas implementações didáticas próprias, incluímos duas bibliotecas amplamente consolidadas e compatíveis com PHP 8.5:

- `monolog/monolog` (`^3.10`) — implementação de referência da **PSR-3**.
- `nyholm/psr7` (`^1.8`) — implementação enxuta e estrita de **PSR-7** e **PSR-17**.
