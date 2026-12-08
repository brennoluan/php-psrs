# Integração: PSR-7 + PSR-15 + PSR-17 (Pipeline HTTP)

## Responsabilidades Individuais

- **PSR-7 (`ServerRequestInterface`, `ResponseInterface`):** mensagens HTTP imutáveis trafegando pelo pipeline.
- **PSR-15 (`MiddlewareInterface`, `RequestHandlerInterface`):** composição em camadas de timing, tratamento de erros, autenticação e handler final.
- **PSR-17 (`ResponseFactoryInterface`, `StreamFactoryInterface`, `ServerRequestFactoryInterface`):** cria mensagens PSR-7 sem acoplar middlewares/handlers a uma implementação concreta (demonstrado trocando `HttpFactory` por `Nyholm\Psr7\Factory\Psr17Factory`).

## Como Executar

```bash
composer run integration:http-pipeline
```
