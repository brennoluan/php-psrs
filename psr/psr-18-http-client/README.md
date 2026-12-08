# PSR-18: HTTP Client

## 1. Identificação e Nome Oficial

- **Número:** PSR-18
- **Nome Oficial:** HTTP Client

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Outubro de 2018 (`psr/http-client` v1.0.0 publicada em 2018-10-30; v1.0.3 em 2023-09-23)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-18/](https://www.php-fig.org/psr/psr-18/)
- Meta Document: [https://www.php-fig.org/psr/psr-18/meta/](https://www.php-fig.org/psr/psr-18/meta/)
- Pacote Oficial: [`psr/http-client`](https://packagist.org/packages/psr/http-client) (`^1.0`)

## 5. Qual Problema Resolve

Permite que SDKs, integrações de APIs e bibliotecas enviem requisições HTTP (PSR-7) e recebam respostas HTTP (PSR-7) sem se acoplar a um cliente concreto (Guzzle, Symfony HttpClient, Buzz, cURL).

## 6. Por que Esse Padrão Foi Criado

Antes da PSR-18, cada SDK PHP exigia sua própria versão de Guzzle ou cURL, causando conflitos de dependência (*dependency hell*) e dificultando testes sem chamadas de rede reais. Com PSR-18 + PSR-17, qualquer SDK pode operar sobre qualquer cliente compatível — inclusive clientes em memória para testes instantâneos.

## 7. Conceitos Fundamentais

1. **Respostas 4xx e 5xx NÃO são exceções:** qualquer resposta HTTP bem formada recebida do servidor (mesmo `400`, `401`, `404`, `500`, `503`) DEVE ser retornada normalmente como `ResponseInterface`. Cabe ao consumidor interpretar o código de status.
2. **Hierarquia oficial de exceções:**
   - `ClientExceptionInterface` — base para qualquer erro durante o envio.
   - `RequestExceptionInterface` — a requisição em si é inválida/malformada (expõe `getRequest()`).
   - `NetworkExceptionInterface` — falha de rede/transporte (DNS, TCP, timeout; expõe `getRequest()`).
3. **Sem mutação oculta:** o cliente não deve alterar a requisição de forma inesperada (lembrando que `RequestInterface` é imutável).
4. **Decorators composáveis:** por ter apenas um método (`sendRequest`), a PSR-18 facilita o padrão *Decorator* (retry, circuit breaker, cache HTTP, autenticação, logging).

## 8. Interfaces e Contratos Envolvidos

Fornecidos pelo pacote oficial **`psr/http-client:^1.0`**:

- `Psr\Http\Client\ClientInterface`
- `Psr\Http\Client\ClientExceptionInterface` (estende `\Throwable`)
- `Psr\Http\Client\RequestExceptionInterface` (estende `ClientExceptionInterface`)
- `Psr\Http\Client\NetworkExceptionInterface` (estende `ClientExceptionInterface`)

## 9. Explicação Detalhada dos Métodos

- `ClientInterface::sendRequest(RequestInterface $request): ResponseInterface` — envia uma requisição PSR-7 e retorna uma resposta PSR-7, lançando `ClientExceptionInterface` apenas em falhas de envio/transporte/requisição inválida.
- `NetworkExceptionInterface::getRequest(): RequestInterface` — retorna a requisição que falhou na rede.
- `RequestExceptionInterface::getRequest(): RequestInterface` — retorna a requisição malformada.

## 10. Exemplos Práticos

- **Implementações didáticas:** [`StubHttpClient`](src/Implementations/StubHttpClient.php), [`RetryingHttpClient`](src/Implementations/RetryingHttpClient.php) e as 3 exceções PSR-18.
- **Básico:** [`examples/basic/send_http_request.php`](examples/basic/send_http_request.php) — demonstra que HTTP 404 retorna `ResponseInterface` sem lançar exceção.
- **Intermediário:** [`examples/intermediate/payment_gateway_client.php`](examples/intermediate/payment_gateway_client.php) — [`PaymentGatewayClient`](src/Examples/PaymentGatewayClient.php) usando PSR-18 + PSR-17.
- **Avançado:** [`examples/advanced/retrying_client_decorator.php`](examples/advanced/retrying_client_decorator.php) — composição do decorator `RetryingHttpClient` recuperando-se de `NetworkException` e HTTP `503`.

## 11. Casos de Uso Reais

- SDKs de gateways de pagamento, provedores de nuvem, APIs REST/GraphQL.
- Testes automatizados rápidos e 100% offline substituindo o cliente real por um `StubHttpClient`.
- Camadas transversais de resiliência (retry exponencial, observabilidade, autenticação OAuth2) via *Decorator Pattern*.

## 12. Boas Práticas

- Combine sempre `ClientInterface` (PSR-18) com `RequestFactoryInterface` e `StreamFactoryInterface` (PSR-17).
- Sempre verifique `$response->getStatusCode()` no consumidor — não espere que 4xx/5xx disparem exceções.
- Em decorators de *retry*, repita apenas operações idempotentes (ou com chave de idempotência) e apenas para `NetworkExceptionInterface` ou códigos transitórios (`429`, `502`, `503`, `504`).

## 13. Erros Comuns

- Configurar um cliente PSR-18 para lançar exceção em HTTP `404`/`500` (violação direta da especificação PSR-18!).
- Assumir que o cliente faz *parsing* automático de JSON ou configura `base_uri` (a PSR-18 lida apenas com `RequestInterface` completos).

## 14. Quando Utilizar

- Sempre que escrever código PHP que faz chamadas HTTP de saída (especialmente bibliotecas reutilizáveis e serviços testáveis).

## 15. Quando Não Utilizar

- Quando precisar de chamadas HTTP **assíncronas/concorrentes** (Promises/Fibers/streaming multiplexado): a PSR-18 é intencionalmente síncrona; avalie HTTP async do Symfony HttpClient, Guzzle Promises ou Amp HTTP Client.

## 16. Relação com Outras PSRs

- **[PSR-7](../psr-7-http-message-interface/README.md):** define `RequestInterface` e `ResponseInterface`.
- **[PSR-17](../psr-17-http-factories/README.md):** cria as requisições enviadas pelo cliente.
- **[PSR-3](../psr-3-logger-interface/README.md):** decorators PSR-18 podem logar latência e falhas de rede.

## 17. Bibliotecas e Implementações Conhecidas

- **Symfony HttpClient (`Psr18Client`)** (`symfony/http-client`)
- **Guzzle 7+** (`guzzlehttp/guzzle` implementa `ClientInterface` nativamente)
- **HTTPlug / PHP-HTTP** (`php-http/curl-client`, `php-http/mock-client`)

## 18. Como Executar os Exemplos

```bash
composer run psr-18:basic
composer run psr-18:intermediate
composer run psr-18:advanced
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-18-http-client/tests
```
