# PSR-17: HTTP Factories

## 1. Identificação e Nome Oficial

- **Número:** PSR-17
- **Nome Oficial:** HTTP Factories

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Julho de 2018 (`psr/http-factory` v1.0.0 publicada em 2018-07-30; v1.1.0 em 2024-04-15)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-17/](https://www.php-fig.org/psr/psr-17/)
- Meta Document: [https://www.php-fig.org/psr/psr-17/meta/](https://www.php-fig.org/psr/psr-17/meta/)
- Pacote Oficial: [`psr/http-factory`](https://packagist.org/packages/psr/http-factory) (`^1.1`)

## 5. Qual Problema Resolve

A PSR-7 padronizou como **ler e transformar** mensagens HTTP, mas não definiu como **instanciá-las**. Sem a PSR-17, middlewares (PSR-15) e clientes HTTP (PSR-18) ficavam obrigados a dar `new` em classes concretas de uma biblioteca PSR-7 específica (Guzzle, Nyholm, Diactoros). A PSR-17 elimina esse acoplamento por meio de 6 interfaces de fábrica.

## 6. Por que Esse Padrão Foi Criado

Ao desenvolver a PSR-15 e a PSR-18, ficou evidente que bibliotecas HTTP independentes precisavam criar respostas de erro (`401`, `404`), requisições de saída, URIs e streams sem amarrar seus consumidores a uma única implementação PSR-7.

## 7. Conceitos Fundamentais

1. **Segregação de Interfaces (ISP):** em vez de uma única fábrica monolítica, a PSR-17 oferece 6 interfaces granulares — cada classe injeta apenas as fábricas de que realmente precisa (ex.: apenas `ResponseFactoryInterface` e `StreamFactoryInterface`).
2. **Implementação unificada opcional:** uma biblioteca provedora pode implementar todas as 6 interfaces em uma única classe (como `HttpFactory` ou `Nyholm\Psr7\Factory\Psr17Factory`), mas o consumidor sempre tipa contra as interfaces específicas.
3. **Sem estado:** fábricas PSR-17 devem ser *stateless* e seguras para reutilização como singletons no container (PSR-11).

## 8. Interfaces e Contratos Envolvidos

Fornecidos pelo pacote oficial **`psr/http-factory:^1.1`**:

- `Psr\Http\Message\RequestFactoryInterface`
- `Psr\Http\Message\ResponseFactoryInterface`
- `Psr\Http\Message\ServerRequestFactoryInterface`
- `Psr\Http\Message\StreamFactoryInterface`
- `Psr\Http\Message\UploadedFileFactoryInterface`
- `Psr\Http\Message\UriFactoryInterface`

## 9. Explicação Detalhada dos Métodos

- `RequestFactoryInterface::createRequest(string $method, $uri): RequestInterface`
- `ResponseFactoryInterface::createResponse(int $code = 200, string $reasonPhrase = ''): ResponseInterface`
- `ServerRequestFactoryInterface::createServerRequest(string $method, $uri, array $serverParams = []): ServerRequestInterface`
- `StreamFactoryInterface::createStream(string $content = ''): StreamInterface`
- `StreamFactoryInterface::createStreamFromFile(string $filename, string $mode = 'r'): StreamInterface`
- `StreamFactoryInterface::createStreamFromResource($resource): StreamInterface`
- `UploadedFileFactoryInterface::createUploadedFile(StreamInterface $stream, ?int $size = null, int $error = \UPLOAD_ERR_OK, ?string $clientFilename = null, ?string $clientMediaType = null): UploadedFileInterface`
- `UriFactoryInterface::createUri(string $uri = ''): UriInterface`

## 10. Exemplos Práticos

- **Implementação didática:** [`HttpFactory`](src/Implementations/HttpFactory.php) implementando todas as 6 interfaces PSR-17.
- **Básico:** [`examples/basic/create_http_objects.php`](examples/basic/create_http_objects.php) — criação de URI, Request, Response e Stream via fábrica.
- **Intermediário:** [`examples/intermediate/response_builder_service.php`](examples/intermediate/response_builder_service.php) — [`JsonResponseBuilder`](src/Examples/JsonResponseBuilder.php) tipado apenas contra `ResponseFactoryInterface` + `StreamFactoryInterface`.
- **Avançado:** [`examples/advanced/nyholm_factory_swap.php`](examples/advanced/nyholm_factory_swap.php) — troca transparente entre nossa `HttpFactory` e `Nyholm\Psr7\Factory\Psr17Factory`.

## 11. Casos de Uso Reais

- Middlewares de autenticação/erro PSR-15 que constroem respostas `401`/`403`/`500` de forma 100% portável.
- SDKs de APIs externas que montam requisições PSR-7 antes de enviá-las por um cliente PSR-18.

## 12. Boas Práticas

- Injete apenas as interfaces granulares necessárias (ex.: `ResponseFactoryInterface` em vez de uma classe concreta `Psr17Factory`).
- Em `composer.json` de bibliotecas open-source, dependa de `psr/http-factory` (e opcionalmente `psr/http-factory-implementation` como pacote virtual) em vez de fixar uma implementação concreta.

## 13. Erros Comuns

- Tipar o construtor contra `Nyholm\Psr7\Factory\Psr17Factory` em vez de `ResponseFactoryInterface`, anulando o benefício da PSR-17.
- Esquecer de validar o `$mode` ou existência do arquivo em implementações customizadas de `createStreamFromFile()`.

## 14. Quando Utilizar

- Sempre que um componente ou biblioteca precisar **criar** mensagens, streams, URIs ou uploads PSR-7 sem acoplamento.

## 15. Quando Não Utilizar

- Quando o componente apenas **lê** ou **modifica** mensagens PSR-7 já existentes recebidas por parâmetro (basta a PSR-7).

## 16. Relação com Outras PSRs

- **[PSR-7](../psr-7-http-message-interface/README.md):** produz os objetos definidos pela PSR-7.
- **[PSR-15](../psr-15-http-handlers/README.md):** middlewares e handlers usam PSR-17 para fabricar respostas.
- **[PSR-18](../psr-18-http-client/README.md):** consumidores de clientes HTTP usam `RequestFactoryInterface` e `StreamFactoryInterface` para construir requisições.

## 17. Bibliotecas e Implementações Conhecidas

- **Nyholm PSR-7** (`nyholm/psr7` — `Psr17Factory`)
- **Guzzle PSR-7** (`guzzlehttp/psr7` — `HttpFactory`)
- **Laminas Diactoros** (`laminas/laminas-diactoros`)
- **HTTPSoft Message** (`httpsoft/http-message`)

## 18. Como Executar os Exemplos

```bash
composer run psr-17:basic
composer run psr-17:intermediate
composer run psr-17:advanced
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-17-http-factories/tests
```
