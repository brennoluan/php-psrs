# PSR-19: PHPDoc tags

> **Status: Draft** — Proposta ainda em rascunho (*Draft*) no PHP-FIG, sem aprovação final nem pacote oficial `psr/*`. Documentação baseada fielmente no rascunho oficial em `php-fig/fig-standards`.

## 1. Identificação e Nome Oficial

- **Número:** PSR-19
- **Nome Oficial:** PHPDoc tags

## 2. Status Atual

**Draft** (editor: Chuck Burgess; sponsor: Michael Cullum).

## 3. Data de Publicação

- **Não publicada como padrão final** (proposta em estado *Draft*).

## 4. Link para a Especificação Oficial

- Proposta Oficial (GitHub `php-fig/fig-standards`): [https://github.com/php-fig/fig-standards/blob/master/proposed/phpdoc-tags.md](https://github.com/php-fig/fig-standards/blob/master/proposed/phpdoc-tags.md)
- Índice PHP-FIG: [https://www.php-fig.org/psr/](https://www.php-fig.org/psr/)

## 5. Qual Problema Resolve

Define o catálogo oficial de tags PHPDoc (`@param`, `@return`, `@throws`, `@deprecated`, `@internal`, `@api`, `@see`, `@method`, `@property`, `{@inheritDoc}`, etc.), sua sintaxe exata, onde cada tag pode ser aplicada e como funciona a herança de documentação entre classes e interfaces.

## 6. Por que Esse Padrão Foi Criado

O rascunho original da PSR-5 cresceu demais ao tentar especificar simultaneamente a gramática dos DocBlocks e o comportamento individual de dezenas de tags. O Working Group dividiu o trabalho em **PSR-5** (estrutura e tipos) e **PSR-19** (catálogo de tags e herança).

## 7. Conceitos Fundamentais

Principais categorias de tags previstas no rascunho oficial da PSR-19:

- **Contrato e Tipos:** `@param`, `@return`, `@var`, `@throws`, `@property`, `@property-read`, `@property-write`, `@method`.
- **Ciclo de Vida e Estabilidade de API:** `@api`, `@internal`, `@deprecated`, `@since`, `@version`.
- **Referências e Metadados:** `@see`, `@link`, `@uses`, `@author`, `@copyright`, `@license`, `@package`, `@generated`, `@source`, `@todo`.
- **Herança de Documentação:** `@inheritDoc` (tag de bloco) e `{@inheritDoc}` (tag inline para expandir a descrição do pai).

## 8. Interfaces e Contratos Envolvidos

A PSR-19 **não define interfaces PHP** nem pacote oficial `psr/*`.

## 9. Explicação Detalhada dos Métodos

Não há métodos definidos na especificação. A classe [`TaggedMoneyValue`](src/Examples/TaggedMoneyValue.php) ilustra na prática o uso combinado de `@api`, `@since`, `@param`, `@return`, `@throws`, `@see`, `@internal` e `@deprecated`.

## 10. Exemplos Práticos

- [`src/Examples/TaggedMoneyValue.php`](src/Examples/TaggedMoneyValue.php) — demonstra tags da PSR-19 validadas estaticamente pelo PHPStan nível 9.

## 11. Casos de Uso Reais

- Sinalizar fronteiras de compatibilidade SemVer (`@api` vs. `@internal`) em bibliotecas Composer.
- Avisar consumidores de bibliotecas sobre depreciações (`@deprecated`, complementado hoje pelo atributo nativo `#[Deprecated]` do PHP 8.4/8.5!).
- Documentar exceções verificáveis por IDEs e analisadores estáticos (`@throws`).

## 12. Boas Práticas

- Em PHP 8.4/8.5+, combine `@deprecated` com o atributo nativo `#[\Deprecated]` quando quiser emitir avisos em tempo de execução além da análise estática.
- Use `@internal` em classes auxiliares que não fazem parte da promessa de compatibilidade retroativa da biblioteca.

## 13. Erros Comuns

- Escrever `@inheritdoc` esperando que o PHP ou o PHPStan copie tipos incompatíveis sem necessidade (ferramentas modernas já herdam DocBlocks automaticamente quando o método filho não redefine o DocBlock).
- Usar `@var` em excesso para "forçar" tipos dentro de métodos quando a correção real está na assinatura ou validação de dados.

## 14. Quando Utilizar

- Sempre que documentar APIs públicas, bibliotecas Composer ou expressar metadados semânticos (`@throws`, `@api`, `@internal`, `@see`) que a sintaxe nativa da linguagem não captura sozinha.

## 15. Quando Não Utilizar

- Quando a própria sintaxe nativa do PHP 8.5 já expressa integralmente o contrato sem perda de informação.

## 16. Relação com Outras PSRs

- **[PSR-5 (PHPDoc Standard)](../psr-5-phpdoc-standard/README.md):** define a estrutura sintática onde as tags da PSR-19 vivem.

## 17. Bibliotecas e Implementações Conhecidas

- `phpdocumentor/reflection-docblock`
- `phpstan/phpdoc-parser`
- `vimeo/psalm`

## 18. Como Executar os Exemplos

```bash
composer analyse
```

## 19. Como Executar os Testes

```bash
composer check
```
