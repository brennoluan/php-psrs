# PSR-2: Coding Style Guide

> **Status: Deprecated** — Em **2019-08-10**, a PSR-2 foi marcada como descontinuada pelo PHP-FIG e substituída pela [**PSR-12: Extended Coding Style Guide**](../psr-12-extended-coding-style/README.md) (atualmente evoluída pelo **PER Coding Style**).

## 1. Identificação e Nome Oficial

- **Número:** PSR-2
- **Nome Oficial:** Coding Style Guide

## 2. Status Atual

**Deprecated** (descontinuada em 10 de agosto de 2019; substituída pela **PSR-12**).

## 3. Data de Publicação

- **Aprovação oficial:** Junho de 2012
- **Descontinuação oficial:** 2019-08-10

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-2/](https://www.php-fig.org/psr/psr-2/)
- Meta Document: [https://www.php-fig.org/psr/psr-2/meta/](https://www.php-fig.org/psr/psr-2/meta/)

## 5. Qual Problema Resolve

Reduzir o atrito cognitivo ao ler código PHP de diferentes desenvolvedores e projetos, eliminando debates improdutivos sobre indentação (tabs vs. espaços), posição de chaves, quebras de linha e espaçamento em estruturas de controle.

## 6. Por que Esse Padrão Foi Criado

Após a aprovação da PSR-1, havia necessidade de um guia completo de formatação visual compartilhado pelos projetos membros do PHP-FIG (como Symfony, Zend Framework, CakePHP e Doctrine).

## 7. Conceitos Fundamentais

As regras centrais da PSR-2 (todas herdadas pela PSR-12) incluem:

- Aderência obrigatória à **PSR-1**.
- Indentação com **4 espaços** (nunca tabs).
- Quebras de linha Unix (`LF`), linha em branco final obrigatória e proibição da tag de fechamento `?>` em arquivos contendo apenas PHP.
- Limite suave de **120 caracteres** por linha (recomendado 80).
- Palavras-chave (`true`, `false`, `null`, `public`, `if`, etc.) sempre em minúsculas.
- Chaves de abertura de classes e métodos em **nova linha**; chaves de estruturas de controle (`if`, `foreach`, `while`) na **mesma linha**.
- Visibilidade obrigatória em todas as propriedades e métodos (`public`, `protected`, `private`).

## 8. Interfaces e Contratos Envolvidos

A PSR-2 não define interfaces PHP nem pacotes no Packagist.

## 9. Explicação Detalhada dos Métodos

Não existem contratos de métodos na especificação. A classe didática [`StyleEvolutionComparison`](src/Examples/StyleEvolutionComparison.php) resume em `keyDifferencesToPsr12()` as principais lacunas da PSR-2 que motivaram a criação da PSR-12.

## 10. Exemplos Práticos

Comparativo conceitual entre o escopo histórico da PSR-2 (PHP 5.3) e a evolução na PSR-12 (PHP 7+ / 8+):

| Aspecto | PSR-2 (2012) | PSR-12 (2019) |
| :--- | :--- | :--- |
| `declare(strict_types=1);` | Não especificado | Bloco de cabeçalho normatizado |
| Tipos de retorno e `null`áveis | Não existiam no PHP 5.3 | `: string`, `: ?int`, `: void` normatizados |
| Visibilidade em constantes | Não existia no PHP 5.3 | Obrigatória (`public const`) |
| `use function` e `use const` | Não especificado | Blocos separados e ordenados |
| Classes anônimas e Traits | Não cobertos em detalhe | Seções dedicadas |

Veja também [`StyleEvolutionComparison.php`](src/Examples/StyleEvolutionComparison.php) e os exemplos executáveis modernos em [PSR-12](../psr-12-extended-coding-style/README.md).

## 11. Casos de Uso Reais

- Compreensão de configurações herdadas (`@PSR2` em `.php-cs-fixer.php` ou `--standard=PSR2` no `phpcs`) durante a migração para `@PSR12` ou `@PER-CS`.

## 12. Boas Práticas

- Substitua qualquer ruleset `PSR2` por **`@PSR12`** (ou **`@PER-CS`**) no PHP-CS-Fixer / PHP_CodeSniffer.

## 13. Erros Comuns

- Configurar projetos PHP 8.x novos com `@PSR2`, deixando sem padronização declarações de `strict_types`, constantes com visibilidade, union types e retornos tipados.

## 14. Quando Utilizar

- Não utilize em novos projetos. Use apenas como referência histórica durante migrações.

## 15. Quando Não Utilizar

- Em qualquer projeto PHP 7.4+ / 8.x. Adote **PSR-12** ou **PER Coding Style**.

## 16. Relação com Outras PSRs

- **Estendia:** [PSR-1](../psr-1-basic-coding-standard/README.md).
- **Substituída por:** [PSR-12](../psr-12-extended-coding-style/README.md) (e posteriormente evoluída pelo **PER Coding Style**).

## 17. Bibliotecas e Implementações Conhecidas

- `friendsofphp/php-cs-fixer` (ruleset legado `@PSR2`, substituído por `@PSR12` e `@PER-CS`).
- `squizlabs/php_codesniffer` (standard legado `PSR2`, substituído por `PSR12`).

## 18. Como Executar os Exemplos

A PSR-2 é um padrão de estilo descontinuado; consulte a validação de estilo moderna executando:

```bash
composer format:check
```

## 19. Como Executar os Testes

As verificações de estilo e exemplos executáveis estão cobertos nos testes da [PSR-1](../psr-1-basic-coding-standard/README.md) e [PSR-12](../psr-12-extended-coding-style/README.md):

```bash
vendor/bin/phpunit psr/psr-12-extended-coding-style/tests
```
