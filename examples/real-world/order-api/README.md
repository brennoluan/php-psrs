# Exemplo Real: API REST de Pedidos sem Framework (9 PSRs Integradas)

Esta mini API REST demonstra como construir uma aplicação PHP 8.5 limpa, testável e completamente desacoplada de frameworks combinando **9 PSRs oficiais**:

| PSR | Papel na Aplicação |
| :--- | :--- |
| **PSR-11** | `AutowiringContainer` como *Composition Root* (`OrderApiApplication`). |
| **PSR-7** | Mensagens HTTP imutáveis (`ServerRequestInterface` e `ResponseInterface`). |
| **PSR-17** | Fabricação desacoplada de respostas e streams (`ResponseFactoryInterface`, `StreamFactoryInterface`). |
| **PSR-15** | Pipeline de middlewares (`TimingHeaderMiddleware`, `ErrorCatchingMiddleware`, `BearerAuthMiddleware`) + `OrderApiHandler`. |
| **PSR-16** | Cache de idempotência para o cabeçalho `Idempotency-Key`. |
| **PSR-14** | Despacho do evento de domínio `OrderCreatedEvent`. |
| **PSR-3** | Auditoria estruturada acionada por listener PSR-14. |
| **PSR-13** | Links hipermídia HATEOAS (`_links` HAL + cabeçalho HTTP `Link` RFC 8288). |
| **PSR-20** | Timestamp determinístico de criação do pedido e expiração do cache de idempotência. |

## Como Executar

```bash
composer run real-world:rest-api
```

## Como Executar os Testes

```bash
vendor/bin/phpunit tests/RealWorldOrderApiTest.php
```
