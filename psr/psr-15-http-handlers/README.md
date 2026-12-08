# PSR-15: HTTP Server Request Handlers

## 1. Identificação e Nome Oficial

- **Número:** PSR-15
- **Nome Oficial:** HTTP Server Request Handlers (HTTP Handlers & Middleware)

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Janeiro de 2018 (`psr/http-server-handler` e `psr/http-server-middleware` v1.0.0 publicadas em 2018-01-22; v1.0.2 em abril de 2023)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-15/](https://www.php-fig.org/psr/psr-15/)
- Meta Document: [https://www.php-fig.org/psr/psr-15/meta/](https://www.php-fig.org/psr/psr-15/meta/)
- Pacotes Oficiais: [`psr/http-server-handler`](https://packagist.org/packages/psr/http-server-handler) (`^1.0`) e [`psr/http-server-middleware`](https://packagist.org/packages/psr/http-server-middleware) (`^1.0`)

## 5. Qual Problema Resolve

Padroniza a arquitetura de processamento de requisições HTTP no servidor através de **Request Handlers** (controladores/ações finais) e **Middlewares** (camadas interceptadoras reutilizáveis para autenticação, CORS, logging, rate-limit, tratamento de erros), permitindo reutilizar o mesmo middleware em qualquer framework compatível.

## 6. Por que Esse Padrão Foi Criado

Antes da PSR-15, bibliotecas adotavam o padrão *double-pass* (`fn ($req, $res, $next)`) que causava problemas com a imutabilidade da PSR-7 (pois um middleware recebia uma `$response` pré-criada que poderia já estar corrompida). A PSR-15 introduziu o modelo *single-pass* baseado em `RequestHandlerInterface`, em que apenas quem realmente produz a resposta a instancia.

## 7. Conceitos Fundamentais

1. **Request Handler (`RequestHandlerInterface`):** recebe `ServerRequestInterface` e obrigatoriamente retorna `ResponseInterface`.
2. **Middleware (`MiddlewareInterface`):** intercepta uma requisição antes e/ou depois de delegar para o próximo `RequestHandlerInterface`:
   - Pode **curto-circuitar** o pipeline (ex.: retornar `401 Unauthorized` sem chamar `$handler->handle()`).
   - Pode **enriquecer a requisição** com `$request->withAttribute(...)` antes de delegar.
   - Pode **modificar a resposta** retornada (ex.: adicionar cabeçalhos de segurança ou tempo de execução).
   - Pode **capturar exceções** ao redor de `$handler->handle($request)`.
3. **Arquitetura em Cebola (*Onion Model*):** o primeiro middleware a receber a requisição é o último a inspecionar a resposta.

## 8. Interfaces e Contratos Envolvidos

Fornecidos por **dois pacotes oficiais separados**:

- `psr/http-server-handler:^1.0` → `Psr\Http\Server\RequestHandlerInterface`
- `psr/http-server-middleware:^1.0` → `Psr\Http\Server\MiddlewareInterface`

## 9. Explicação Detalhada dos Métodos

- `RequestHandlerInterface::handle(ServerRequestInterface $request): ResponseInterface` — processa a requisição e produz uma resposta HTTP.
- `MiddlewareInterface::process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface` — processa a requisição, podendo produzir a resposta diretamente ou delegar a `$handler->handle($request)`.

## 10. Exemplos Práticos

- **Implementação didática:** [`MiddlewareDispatcher`](src/Implementations/MiddlewareDispatcher.php).
- **Básico:** [`examples/basic/single_handler.php`](examples/basic/single_handler.php) — execução isolada de [`ProfileHandler`](src/Examples/ProfileHandler.php).
- **Intermediário:** [`examples/intermediate/auth_middleware_stack.php`](examples/intermediate/auth_middleware_stack.php) — [`BearerAuthMiddleware`](src/Examples/BearerAuthMiddleware.php) curto-circuitando requisições sem token e propagando `authenticated_user`.
- **Avançado:** [`examples/advanced/error_and_timing_pipeline.php`](examples/advanced/error_and_timing_pipeline.php) — composição de [`TimingHeaderMiddleware`](src/Examples/TimingHeaderMiddleware.php) + [`ErrorCatchingMiddleware`](src/Examples/ErrorCatchingMiddleware.php).

## 11. Casos de Uso Reais

- Pipeline completo de APIs REST (CORS, Autenticação JWT/Bearer, Rate Limiting, Compressão, Logging, Error Handling, Roteamento).
- Reutilização de middlewares open-source independentes de framework (ex.: `middlewares/*`).

## 12. Boas Práticas

- Mantenha middlewares **stateless** (sem armazenar dados da requisição em propriedades de instância), garantindo segurança em servidores de longa duração (RoadRunner, Swoole, FrankenPHP).
- Use **PSR-17** dentro dos middlewares para criar respostas de erro (`401`, `403`, `429`, `500`).
- Posicione o `ErrorCatchingMiddleware` nas camadas mais externas da pilha.

## 13. Erros Comuns

- Guardar o `$request` ou estado mutável em propriedades do middleware (vazamento de dados entre requisições em workers persistentes).
- Implementar o pipeline mutando um `SplQueue` compartilhado (quebra reentrância se `handle()` for chamado mais de uma vez).
- Acoplar o middleware a `new Response()` concreto em vez de injetar `ResponseFactoryInterface`.

## 14. Quando Utilizar

- Em qualquer aplicação HTTP, microserviço, gateway ou biblioteca de middleware PHP moderna.

## 15. Quando Não Utilizar

- Em processos puramente assíncronos/CLI sem protocolo HTTP.

## 16. Relação com Outras PSRs

- **[PSR-7](../psr-7-http-message-interface/README.md):** mensagens de entrada e saída.
- **[PSR-17](../psr-17-http-factories/README.md):** criação desacoplada de respostas dentro de handlers e middlewares.
- **[PSR-3](../psr-3-logger-interface/README.md):** middlewares de auditoria e erro registram falhas via `LoggerInterface`.

## 17. Bibliotecas e Implementações Conhecidas

- **Slim Framework 4** (`slim/slim`)
- **Mezzio** (`mezzio/mezzio`, `laminas/laminas-stratigility`)
- **Middlewares Collection** (`middlewares/utils`, `middlewares/cors`, `middlewares/negotiation`)
- **Relay** (`relay/relay`)

## 18. Como Executar os Exemplos

```bash
composer run psr-15:basic
composer run psr-15:intermediate
composer run psr-15:advanced
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-15-http-handlers/tests
```
