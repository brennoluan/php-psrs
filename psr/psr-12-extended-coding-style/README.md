# PSR-12: Extended Coding Style Guide

## 1. Identificação e Nome Oficial

- **Número:** PSR-12
- **Nome Oficial:** Extended Coding Style Guide

## 2. Status Atual

**Accepted**

> **Nota de evolução:** a PSR-12 permanece oficialmente com status **Accepted** no índice de PSRs do PHP-FIG. Em paralelo, o PHP-FIG criou o [**PER Coding Style (PER-CS)**](https://www.php-fig.org/per/coding-style/) — um *PHP Evolving Recommendation* (versão 3.1 em agosto de 2026) que estende, expande e substitui a PSR-12 para acompanhar recursos recentes do PHP (enums, attributes, property hooks, asymmetric visibility, pipe operator). Neste repositório, a aderência à **PSR-12** é garantida automaticamente via PHP-CS-Fixer.

## 3. Data de Publicação

- **Aprovação oficial:** Agosto/Setembro de 2019 (anunciada em 30 de setembro de 2019 no blog oficial do PHP-FIG)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-12/](https://www.php-fig.org/psr/psr-12/)
- Meta Document: [https://www.php-fig.org/psr/psr-12/meta/](https://www.php-fig.org/psr/psr-12/meta/)
- Evolução PER-CS: [https://www.php-fig.org/per/coding-style/](https://www.php-fig.org/per/coding-style/)

## 5. Qual Problema Resolve

Moderniza a formatação padronizada de código PHP além da antiga PSR-2, cobrindo `declare(strict_types=1);`, tipos de retorno, tipos anuláveis, visibilidade de constantes, blocos separados de `use` (`class`, `function`, `const`), traits, classes anônimas e operadores modernos.

## 6. Por que Esse Padrão Foi Criado

A PSR-2 foi aprovada em 2012 (era PHP 5.3). Entre o PHP 5.4 e o PHP 7.4 surgiram dezenas de construções sintáticas sem padronização oficial, gerando interpretações divergentes entre ferramentas de lint e equipes. A PSR-12 consolidou essas regras e tornou vinculantes as erratas da PSR-2.

## 7. Conceitos Fundamentais

1. **Base:** estende e exige aderência total à **PSR-1**.
2. **Ordem obrigatória do cabeçalho de arquivo:**
   1. Tag de abertura `<?php`
   2. Docblock de arquivo (se houver)
   3. Declarações `declare(...)` (ex.: `declare(strict_types=1);`)
   4. Declaração `namespace`
   5. Declarações `use` baseadas em classes
   6. Declarações `use function`
   7. Declarações `use const`
   *(com exatamente uma linha em branco entre cada bloco presente).*
3. **Formatação:** 4 espaços, `LF`, sem tag `?>` em arquivos somente PHP, linha final em branco, limite suave de 120 caracteres.
4. **Visibilidade obrigatória:** em propriedades, métodos **e constantes de classe**.
5. **Tipos:** espaço após `:` no tipo de retorno (`): string`), sem espaço entre `?` e tipo (`?string`), sem espaço antes de `:`.
6. **Estruturas de controle:** espaço após palavra-chave (`if ($x)`), chave de abertura na mesma linha, `elseif` (nunca `else if`).
7. **Traits e Classes anônimas:** um `use` por linha dentro da classe, chaves de classes anônimas na mesma linha de `new class`.

## 8. Interfaces e Contratos Envolvidos

A PSR-12 não define interfaces PHP nem pacote `psr/*`. É um padrão normativo de estilo de código verificável automaticamente por ferramentas estáticas.

## 9. Explicação Detalhada dos Métodos

Não existem métodos definidos pela especificação. No exemplo [`OrderSummaryFormatter`](src/Examples/OrderSummaryFormatter.php), demonstramos em código executável:

- Bloco de cabeçalho completo (`<?php`, `declare(strict_types=1);`, `namespace`, `use`, `use function`, `use const`).
- Constantes com visibilidade explícita (`public const`, `private const`).
- Assinatura multi-linha com *trailing comma*, parâmetro anulável `?string` e tipo de retorno `: string`.

## 10. Exemplos Práticos

- **Básico:** [`examples/basic/formatted_service.php`](examples/basic/formatted_service.php) — executa `OrderSummaryFormatter` aderente à PSR-12.
- **Automação real:** veja [`.php-cs-fixer.php`](../../.php-cs-fixer.php) na raiz deste repositório.

## 11. Casos de Uso Reais

- Padronização automática em pipelines de CI/CD (`composer format:check`) para bloquear pull requests fora do estilo.
- Eliminação de ruído em *code reviews* — revisores focam em arquitetura e lógica em vez de indentação e espaçamento.

## 12. Boas Práticas

- Nunca valide PSR-12 "no olho": configure `friendsofphp/php-cs-fixer` (`@PSR12`) ou `squizlabs/php_codesniffer` (`PSR12`) no CI e em pre-commit hooks.
- Combine `@PSR12` com `declare_strict_types => true`, `no_unused_imports => true` e `ordered_imports`.
- Ao adotar sintaxes novas do PHP 8.4/8.5 (como *property hooks*), consulte também o **PER Coding Style**.

## 13. Erros Comuns

- Colocar `declare(strict_types=1);` na mesma linha de `<?php` sem separar ou fora da ordem de cabeçalho.
- Misturar `use`, `use function` e `use const` no mesmo bloco sem linhas em branco.
- Escrever `else if` em vez de `elseif`.
- Esquecer visibilidade em constantes (`const FOO = 1;` em vez de `public const FOO = 1;`).

## 14. Quando Utilizar

- **Em todos os projetos PHP modernos** (ou sua evolução direta **PER Coding Style**).

## 15. Quando Não Utilizar

- Apenas em projetos que já migraram explicitamente para **PER Coding Style** (que é um superconjunto evolutivo da PSR-12) ou em bases legadas que seguem um guia proprietário pré-existente sem plano de reformatação.

## 16. Relação com Outras PSRs

- **Estende:** [PSR-1](../psr-1-basic-coding-standard/README.md).
- **Substitui:** [PSR-2](../psr-2-coding-style-guide/README.md) *(Deprecated)*.
- **Evoluída por:** **PER Coding Style** ([php-fig.org/per/coding-style](https://www.php-fig.org/per/coding-style/)).

## 17. Bibliotecas e Implementações Conhecidas

- `friendsofphp/php-cs-fixer` (`@PSR12`, `@PER-CS`).
- `squizlabs/php_codesniffer` (`--standard=PSR12`).
- `laravel/pint` (baseado em PHP-CS-Fixer).

## 18. Como Executar os Exemplos

```bash
composer run psr-12:basic
composer format:check
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-12-extended-coding-style/tests
```
