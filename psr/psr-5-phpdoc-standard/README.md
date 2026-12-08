# PSR-5: PHPDoc Standard

> **Status: Draft** — Esta PSR ainda está em estágio de rascunho (*Draft*) no PHP-FIG e **não possui aprovação final nem pacote oficial `psr/*`**. As informações abaixo refletem fielmente o documento oficial em andamento em `php-fig/fig-standards`.

## 1. Identificação e Nome Oficial

- **Número:** PSR-5
- **Nome Oficial:** PHPDoc Standard

## 2. Status Atual

**Draft** (em elaboração pelo Working Group; editor: Chuck Burgess; sponsor: Michael Cullum).

## 3. Data de Publicação

- **Não publicada como padrão final** (proposta em estado *Draft*).

## 4. Link para a Especificação Oficial

- Proposta Oficial (GitHub `php-fig/fig-standards`): [https://github.com/php-fig/fig-standards/blob/master/proposed/phpdoc.md](https://github.com/php-fig/fig-standards/blob/master/proposed/phpdoc.md)
- Índice PHP-FIG: [https://www.php-fig.org/psr/](https://www.php-fig.org/psr/)

## 5. Qual Problema Resolve

Visa formalizar a sintaxe, estrutura gramatical (ABNF) e semântica de **DocBlocks (PHPDoc)** no PHP, garantindo que IDEs, geradores de documentação (phpDocumentor) e analisadores estáticos (PHPStan, Psalm) interpretem comentários de documentação e expressões de tipo de forma consistente.

## 6. Por que Esse Padrão Foi Criado

O formato PHPDoc evoluiu organicamente a partir do Javadoc e do phpDocumentor 1/2 sem uma gramática formal única. A PSR-5 busca padronizar a estrutura do bloco (`Summary`, `Description`, `Tags`) e a sintaxe de tipos (incluindo arrays tipados, uniões, FQSENs e keywords), enquanto delega o catálogo individual de tags para a proposta complementar **PSR-19**.

## 7. Conceitos Fundamentais

Conforme o rascunho oficial da PSR-5:

1. **DocComment vs. DocBlock:** o *DocComment* (`/** ... */`) é o comentário sintático do PHP; o *DocBlock* é a interpretação estruturada desse comentário associada a um *Structural Element* (arquivo, classe, interface, trait, método, função, propriedade, constante).
2. **Anatomia de um DocBlock:**
   - **Summary:** resumo conciso de uma frase (primeira linha).
   - **Description:** explicação detalhada opcional (suporta Markdown/texto livre).
   - **Tags:** metadados iniciados por `@tagName` (catálogo especificado na PSR-19).
3. **Gramática de Tipos (Appendix A):** formaliza keywords (`string`, `int`, `bool`, `float`, `object`, `mixed`, `array`, `callable`, `null`, `void`, `never`, `self`, `$this`, `static`), tipos compostos com `|` e coleções (`Type[]`).

## 8. Interfaces e Contratos Envolvidos

A PSR-5 **não define interfaces PHP** nem pacote oficial `psr/*`. Trata-se de uma proposta de padrão sintático/documental.

## 9. Explicação Detalhada dos Métodos

Não existem contratos de métodos normativos na PSR-5. No exemplo didático [`DocumentedOrderCalculator`](src/Examples/DocumentedOrderCalculator.php), demonstramos um DocBlock completo (Summary + Description + Tags) complementando a tipagem nativa do PHP 8.5 com tipos genéricos (`list<array{...}>`) verificados pelo PHPStan nível 9.

## 10. Exemplos Práticos

- [`src/Examples/DocumentedOrderCalculator.php`](src/Examples/DocumentedOrderCalculator.php) — demonstra a anatomia completa de um DocBlock segundo a proposta PSR-5 combinado com tipagem estrita do PHP 8.5.

## 11. Casos de Uso Reais

- Expressar informações de tipo que a sintaxe nativa do PHP ainda não representa (ex.: *generics* `list<Order>`, *array shapes* `array{id: int, name: string}`, `@template`).
- Geração automática de documentação técnica de APIs e bibliotecas com phpDocumentor.
- Autocompletar preciso e detecção de bugs em IDEs (PhpStorm, Intelephense) e analisadores estáticos (PHPStan, Psalm).

## 12. Boas Práticas

- **Não duplique o que já está óbvio na assinatura PHP 8.5:** evite `@param string $name` se não houver descrição útil ou refinamento de tipo (como `non-empty-string`).
- Use DocBlocks quando agregarem valor real: tipos genéricos, shapes de array, contratos de exceção (`@throws`) e explicações de intenção de negócio.
- Valide seus DocBlocks continuamente com PHPStan ou Psalm para evitar documentação obsoleta.

## 13. Erros Comuns

- Tratar a PSR-5 como padrão já aprovado (*Accepted*) — ela ainda é **Draft**.
- Escrever DocBlocks redundantes e desatualizados que contradizem a assinatura real do método.
- Confundir `/* comentário comum */` com `/** DocComment */` (apenas dois asteriscos criam um DocComment acessível via `Reflection::getDocComment()`).

## 14. Quando Utilizar

- Use as convenções consolidadas da proposta PSR-5 junto à sintaxe estendida do PHPStan/Psalm sempre que precisar documentar APIs públicas ou refinar tipos para análise estática.

## 15. Quando Não Utilizar

- Não adicione DocBlocks triviais em getters/setters já completamente tipados pelo PHP 8.5 quando não acrescentam contexto nem refinamento de tipo.

## 16. Relação com Outras PSRs

- **[PSR-19 (PHPDoc tags)](../psr-19-phpdoc-tags/README.md):** proposta irmã (*Draft*) que especifica o catálogo detalhado de cada tag (`@param`, `@return`, `@throws`, `@deprecated`, etc.).
- **[PSR-12](../psr-12-extended-coding-style/README.md):** define a posição do DocBlock de arquivo no cabeçalho PHP.

## 17. Bibliotecas e Implementações Conhecidas

- **phpDocumentor** (`phpdocumentor/reflection-docblock`)
- **PHPStan** (`phpstan/phpstan` + `phpstan/phpdoc-parser`)
- **Psalm** (`vimeo/psalm`)

## 18. Como Executar os Exemplos

Valide a tipagem e a consistência dos DocBlocks do exemplo via PHPStan nível 9:

```bash
composer analyse
```

## 19. Como Executar os Testes

A PSR-5 não possui contrato executável oficial; a validação estática dos exemplos é coberta por:

```bash
composer check
```
