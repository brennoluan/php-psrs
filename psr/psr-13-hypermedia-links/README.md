# PSR-13: Hypermedia Links

## 1. Identificação e Nome Oficial

- **Número:** PSR-13
- **Nome Oficial:** Link Definition Interfaces (Hypermedia Links)

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Outubro de 2016 / Junho de 2017 (`psr/link` v1.0.0 publicada em 2016-10-28; v2.0.1 em 2021-03-11)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-13/](https://www.php-fig.org/psr/psr-13/)
- Meta Document: [https://www.php-fig.org/psr/psr-13/meta/](https://www.php-fig.org/psr/psr-13/meta/)
- Pacote Oficial: [`psr/link`](https://packagist.org/packages/psr/link) (`^2.0`)

## 5. Qual Problema Resolve

Fornece uma representação padronizada e independente de formato (HAL, JSON:API, Atom, cabeçalho HTTP `Link` / RFC 8288, HTTP/2 Preload) para links hipermídia e relações entre recursos web.

## 6. Por que Esse Padrão Foi Criado

APIs HATEOAS, frameworks REST e bibliotecas de *HTTP Preload / Early Hints* precisavam trocar metadados de links (`href`, `rel`, atributos e *URI Templates* RFC 6570) sem acoplar o produtor de links ao serializador final (JSON HAL vs. cabeçalho HTTP `Link`).

## 7. Conceitos Fundamentais

1. **Link (`LinkInterface`):** representa um único link com destino (`href`), indicador de *URI Template* (RFC 6570), uma ou mais relações (`rels`) e atributos chave-valor.
2. **Provedor de Links (`LinkProviderInterface`):** agrega múltiplos `LinkInterface` e permite filtrá-los por relação (`getLinksByRel()`).
3. **Imutabilidade evolutiva (`EvolvableLinkInterface` e `EvolvableLinkProviderInterface`):** interfaces separadas para adicionar/remover relações, atributos e links retornando novas instâncias imutáveis.

## 8. Interfaces e Contratos Envolvidos

Fornecidos pelo pacote oficial **`psr/link:^2.0`**:

- `Psr\Link\LinkInterface`
- `Psr\Link\EvolvableLinkInterface` (estende `LinkInterface`)
- `Psr\Link\LinkProviderInterface`
- `Psr\Link\EvolvableLinkProviderInterface` (estende `LinkProviderInterface`)

## 9. Explicação Detalhada dos Métodos

### `LinkInterface` & `EvolvableLinkInterface`
- `getHref(): string` — URI absoluta, relativa ou URI Template (RFC 6570).
- `isTemplated(): bool` — `true` se `href` for um URI Template (ex.: `/orders/{id}`).
- `getRels(): string[]` — lista de relações (ex.: `self`, `next`, `preload`).
- `getAttributes(): array` — atributos adicionais (`type`, `title`, `as`, `method`, etc.).
- `withHref()`, `withRel()`, `withoutRel()`, `withAttribute()`, `withoutAttribute()` — retornam novas instâncias modificadas.

### `LinkProviderInterface` & `EvolvableLinkProviderInterface`
- `getLinks(): iterable` — retorna todos os links do provedor.
- `getLinksByRel(string $rel): iterable` — filtra links que possuem a relação `$rel`.
- `withLink(LinkInterface $link): static` e `withoutLink(LinkInterface $link): static` — retornam nova coleção.

## 10. Exemplos Práticos

- **Implementações didáticas:** [`Link`](src/Implementations/Link.php) e [`GenericLinkProvider`](src/Implementations/GenericLinkProvider.php).
- **Básico:** [`examples/basic/link_header.php`](examples/basic/link_header.php) — geração de cabeçalho HTTP `Link` (RFC 8288) para `preload` e `canonical`.
- **Intermediário:** [`examples/intermediate/hateoas_order_resource.php`](examples/intermediate/hateoas_order_resource.php) — recurso de pedido HATEOAS em formato HAL `_links` com URI Template.
- **Avançado:** [`examples/advanced/api_pagination_links.php`](examples/advanced/api_pagination_links.php) — paginação REST combinando PSR-13 + PSR-7 + PSR-17 (`Link` header + HAL JSON).

## 11. Casos de Uso Reais

- APIs REST nível 3 do Modelo de Maturidade de Richardson (HATEOAS / HAL / JSON:API).
- Cabeçalhos HTTP `Link` para paginação (`prev`, `next`, `first`, `last`) e HTTP/2 / 103 Early Hints (`rel="preload"`).

## 12. Boas Práticas

- Mantenha a produção de links (PSR-13) separada da serialização (RFC 8288 Header vs. HAL JSON).
- Use relações registradas na IANA (`self`, `next`, `prev`, `canonical`, `preload`) sempre que aplicável.

## 13. Erros Comuns

- Retornar `false` em `isTemplated()` quando a URI contém expressões RFC 6570 (`{id}`, `{?page}`).
- Mutar um `Link` ou `LinkProvider` *in-place* em vez de clonar e retornar nova instância nos métodos `with*()`/`without*()`.

## 14. Quando Utilizar

- Em APIs hipermídia (HATEOAS), paginação padronizada por cabeçalhos `Link` e recursos de *WebLink / Preload*.

## 15. Quando Não Utilizar

- Em APIs RPC simples ou endpoints internos onde links navegáveis não agregam valor aos clientes.

## 16. Relação com Outras PSRs

- **[PSR-7](../psr-7-http-message-interface/README.md) e [PSR-17](../psr-17-http-factories/README.md):** links PSR-13 são frequentemente anexados ao cabeçalho `Link` de uma `ResponseInterface`.

## 17. Bibliotecas e Implementações Conhecidas

- **Symfony WebLink** (`symfony/web-link`)
- **Fig Link Util** (`fig/link-util`)

## 18. Como Executar os Exemplos

```bash
composer run psr-13:basic
composer run psr-13:intermediate
composer run psr-13:advanced
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-13-hypermedia-links/tests
```
