# PSR-7: HTTP Message Interface

## 1. Identificação e Nome Oficial

- **Número:** PSR-7
- **Nome Oficial:** HTTP Message Interface

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Maio de 2015 (`psr/http-message` v1.0.0 publicada em 2015-05-04; v2.0 com tipagem nativa completa publicada em 2023-04-04)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-7/](https://www.php-fig.org/psr/psr-7/)
- Meta Document: [https://www.php-fig.org/psr/psr-7/meta/](https://www.php-fig.org/psr/psr-7/meta/)
- Pacote Oficial: [`psr/http-message`](https://packagist.org/packages/psr/http-message) (`^2.0`)

## 5. Qual Problema Resolve

Abstrai mensagens HTTP (RFC 7230/7231) — requisições de cliente, requisições recebidas no servidor, respostas, URIs, streams e uploads — em contratos imutáveis e independentes de superglobais (`$_GET`, `$_POST`, `$_SERVER`, `$_FILES`), viabilizando interoperabilidade total entre frameworks, middlewares e clientes HTTP.

## 6. Por que Esse Padrão Foi Criado

Cada framework PHP possuía seu próprio objeto `Request` e `Response` mutável, impedindo que um middleware ou biblioteca HTTP escrita para um ecossistema rodasse em outro. A PSR-7 tornou-se a fundação de todo o ecossistema HTTP moderno do PHP-FIG (PSR-15, PSR-17 e PSR-18).

## 7. Conceitos Fundamentais

1. **Imutabilidade (*Value Objects*):** `RequestInterface`, `ServerRequestInterface`, `ResponseInterface` e `UriInterface` são **imutáveis**. Todo método `with*()` DEVE retornar uma nova instância preservando o estado da anterior.
2. **Streams para corpos HTTP (`StreamInterface`):** corpos são fluxos de bytes, permitindo manipular payloads grandes ou arquivos sem carregar tudo em memória. *(Atenção: o stream subjacente é um ponteiro mutável de I/O).*
3. **Cabeçalhos case-insensitive preservando casing original:** `getHeader('content-type')` encontra `Content-Type`, enquanto `getHeaders()` devolve o nome exatamente como registrado.
4. **Separação Cliente vs. Servidor:** `RequestInterface` representa requisições de saída (usadas por clientes PSR-18); `ServerRequestInterface` adiciona metadados de servidor (`$_SERVER`, cookies, query params, parsed body, uploaded files e `attributes` para comunicação entre middlewares).

## 8. Interfaces e Contratos Envolvidos

Fornecidos pelo pacote oficial **`psr/http-message:^2.0`**:

- `Psr\Http\Message\MessageInterface`
- `Psr\Http\Message\RequestInterface`
- `Psr\Http\Message\ServerRequestInterface`
- `Psr\Http\Message\ResponseInterface`
- `Psr\Http\Message\StreamInterface`
- `Psr\Http\Message\UriInterface`
- `Psr\Http\Message\UploadedFileInterface`

## 9. Explicação Detalhada dos Métodos

- **`MessageInterface`:** `getProtocolVersion()`, `withProtocolVersion()`, `getHeaders()`, `hasHeader()`, `getHeader()`, `getHeaderLine()`, `withHeader()`, `withAddedHeader()`, `withoutHeader()`, `getBody()`, `withBody()`.
- **`RequestInterface`:** `getRequestTarget()`, `withRequestTarget()`, `getMethod()`, `withMethod()`, `getUri()`, `withUri($uri, $preserveHost)`.
- **`ServerRequestInterface`:** `getServerParams()`, `getCookieParams()`, `withCookieParams()`, `getQueryParams()`, `withQueryParams()`, `getUploadedFiles()`, `withUploadedFiles()`, `getParsedBody()`, `withParsedBody()`, `getAttributes()`, `getAttribute()`, `withAttribute()`, `withoutAttribute()`.
- **`ResponseInterface`:** `getStatusCode()`, `withStatus($code, $reasonPhrase)`, `getReasonPhrase()`.
- **`StreamInterface`:** `__toString()`, `close()`, `detach()`, `getSize()`, `tell()`, `eof()`, `isSeekable()`, `seek()`, `rewind()`, `isWritable()`, `write()`, `isReadable()`, `read()`, `getContents()`, `getMetadata()`.
- **`UriInterface`:** `getScheme()`, `getAuthority()`, `getUserInfo()`, `getHost()`, `getPort()`, `getPath()`, `getQuery()`, `getFragment()` e respectivos `with*()`.
- **`UploadedFileInterface`:** `getStream()`, `moveTo()`, `getSize()`, `getError()`, `getClientFilename()`, `getClientMediaType()`.

## 10. Exemplos Práticos

- **Implementações didáticas:** [`Stream`](src/Implementations/Stream.php), [`Uri`](src/Implementations/Uri.php), [`AbstractMessage`](src/Implementations/AbstractMessage.php), [`Request`](src/Implementations/Request.php), [`ServerRequest`](src/Implementations/ServerRequest.php), [`Response`](src/Implementations/Response.php) e [`UploadedFile`](src/Implementations/UploadedFile.php).
- **Básico:** [`examples/basic/request_response_immutability.php`](examples/basic/request_response_immutability.php) — prova prática de imutabilidade de `Request` e `Response`.
- **Intermediário:** [`examples/intermediate/json_api_messages.php`](examples/intermediate/json_api_messages.php) — `ServerRequest` com parsed body/atributos e resposta JSON inspecionada por [`JsonResponseInspector`](src/Examples/JsonResponseInspector.php).
- **Avançado:** [`examples/advanced/nyholm_interop.php`](examples/advanced/nyholm_interop.php) — interoperabilidade real entre nossa implementação didática e `nyholm/psr7`.

## 11. Casos de Uso Reais

- APIs REST, gateways, proxies reversos, SDKs HTTP e microframeworks (Slim, Mezzio, Spiral, RoadRunner).

## 12. Boas Práticas

- **Sempre capture o retorno dos métodos `with*()`:** `$response = $response->withHeader(...);`.
- Nunca instancie classes concretas PSR-7 dentro de bibliotecas reutilizáveis; use **PSR-17 (HTTP Factories)**.
- Sempre faça `rewind()` no stream (ou converta `(string) $stream`) se ele já tiver sido lido ou escrito anteriormente.

## 13. Erros Comuns

- Chamar `$response->withHeader('X-Foo', 'bar');` ignorando o retorno (o objeto original não é alterado!).
- Ler `$response->getBody()->getContents()` duas vezes seguidas sem `rewind()` (a segunda chamada retorna `''` por estar em EOF).
- Modificar `$_SERVER` ou `$_GET` diretamente em middlewares em vez de usar `withAttribute()` / `withQueryParams()`.

## 14. Quando Utilizar

- Sempre que construir middlewares, clientes HTTP, SDKs ou aplicações HTTP desacopladas de frameworks.

## 15. Quando Não Utilizar

- Em aplicações puramente CLI sem camada HTTP, ou em projetos fortemente acoplados a um framework específico que não expõe fronteiras PSR-7 (embora existam bridges como `symfony/psr-http-message-bridge`).

## 16. Relação com Outras PSRs

- **[PSR-17](../psr-17-http-factories/README.md):** cria instâncias PSR-7 sem acoplamento.
- **[PSR-15](../psr-15-http-handlers/README.md):** handlers e middlewares processam `ServerRequestInterface` e retornam `ResponseInterface`.
- **[PSR-18](../psr-18-http-client/README.md):** clientes HTTP enviam `RequestInterface` e devolvem `ResponseInterface`.
- **[PSR-13](../psr-13-hypermedia-links/README.md):** gera cabeçalhos `Link` e respostas HATEOAS sobre PSR-7.

## 17. Bibliotecas e Implementações Conhecidas

- **Nyholm PSR-7** (`nyholm/psr7` — utilizada no exemplo avançado)
- **Guzzle PSR-7** (`guzzlehttp/psr7`)
- **Laminas Diactoros** (`laminas/laminas-diactoros`)

## 18. Como Executar os Exemplos

```bash
composer run psr-7:basic
composer run psr-7:intermediate
composer run psr-7:advanced
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-7-http-message-interface/tests
```
