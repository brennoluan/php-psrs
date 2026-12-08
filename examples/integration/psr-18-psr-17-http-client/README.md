# Integração: PSR-18 (HTTP Client) + PSR-17 (HTTP Factories)

## Responsabilidades Individuais

- **PSR-17 (`RequestFactoryInterface`, `StreamFactoryInterface`):** constrói a requisição PSR-7 e seu corpo JSON usando `Nyholm\Psr7\Factory\Psr17Factory`.
- **PSR-18 (`ClientInterface`):** envia a requisição HTTP com resiliência via decorator `RetryingHttpClient`.

## Como Executar

```bash
composer run integration:http-client
```
