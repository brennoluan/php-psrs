# PSR-1: Basic Coding Standard

## 1. Identificação e Nome Oficial

- **Número:** PSR-1
- **Nome Oficial:** Basic Coding Standard

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Junho de 2012

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-1/](https://www.php-fig.org/psr/psr-1/)
- Meta Document: [https://www.php-fig.org/psr/psr-1/meta/](https://www.php-fig.org/psr/psr-1/meta/)

## 5. Qual Problema Resolve

Estabelece os requisitos técnicos mínimos e universais para que códigos PHP de diferentes autores e bibliotecas possam ser combinados sem conflitos de codificação de caracteres, tags PHP incompatíveis, efeitos colaterais inesperados ao carregar arquivos e inconsistências de nomenclatura.

## 6. Por que Esse Padrão Foi Criado

Antes da PSR-1, projetos PHP frequentemente misturavam declarações de classe com execução direta (`echo`, `ini_set`, conexões de banco), usavam short open tags (`<?`), arquivos com UTF-8 BOM (quebrando cabeçalhos HTTP) e convenções conflitantes para nomes de classes e métodos.

## 7. Conceitos Fundamentais

1. **Tags PHP:** arquivos DEVEM usar apenas `<?php` e `<?=`.
2. **Codificação:** arquivos DEVEM usar exclusivamente **UTF-8 sem BOM**.
3. **Separação de responsabilidades por arquivo:** um arquivo DEVE declarar símbolos (classes, funções, constantes, enums) **OU** causar efeitos colaterais (*side effects* como gerar saída, alterar configurações, incluir arquivos), mas **NÃO AMBOS**.
4. **Autoloading:** namespaces e classes DEVEM seguir um padrão de autoloading (PSR-4 atualmente).
5. **Nomenclatura obrigatória:**
   - **Classes:** `StudlyCaps` (PascalCase), ex.: `InvoiceCalculator`.
   - **Constantes de classe:** `UPPER_SNAKE_CASE`, ex.: `DEFAULT_TAX_RATE`.
   - **Métodos:** `camelCase`, ex.: `calculateTotalWithTax()`.
6. **Propriedades:** a PSR-1 deliberadamente **não** impõe convenção para propriedades (`$camelCase`, `$snake_case`, etc.), recomendando apenas consistência dentro do escopo.

## 8. Interfaces e Contratos Envolvidos

A PSR-1 não define interfaces PHP nem pacote oficial no Packagist — trata-se de um padrão normativo de estrutura e nomenclatura de código-fonte.

## 9. Explicação Detalhada dos Métodos

Não há métodos especificados pela PSR-1. Nos exemplos didáticos deste módulo:

- [`InvoiceCalculator`](src/Examples/InvoiceCalculator.php): demonstra uma classe `StudlyCaps` com constantes `UPPER_SNAKE_CASE`, métodos `camelCase` e zero efeitos colaterais no arquivo.
- [`NamingConventionValidator`](src/Examples/NamingConventionValidator.php): oferece `isValidClassName()`, `isValidConstantName()` e `isValidMethodName()` para validar identificadores segundo as regras da PSR-1.

## 10. Exemplos Práticos

- **Básico:** [`examples/basic/conventions_demo.php`](examples/basic/conventions_demo.php) — instancia `InvoiceCalculator` e executa `NamingConventionValidator` sobre identificadores válidos e inválidos.

## 11. Casos de Uso Reais

- Base obrigatória de qualquer projeto PHP profissional (bibliotecas open-source, APIs, CLIs, sistemas legados em modernização).
- Requisito prévio direto para adoção de **PSR-12** e **PER Coding Style**.

## 12. Boas Práticas

- Configure `.editorconfig` com `charset = utf-8` e `end_of_line = lf`.
- Automatize a verificação de nomenclatura e estrutura no CI com PHP_CodeSniffer (`PSR1`) ou PHP-CS-Fixer (`@PSR12`).
- Separe rigorosamente arquivos de bootstrap/entrypoints (`public/index.php`, `bin/console`) dos arquivos de classes (`src/`).

## 13. Erros Comuns

- Colocar `echo` ou `define()` global no mesmo arquivo que declara uma classe.
- Salvar arquivos em UTF-8 **com BOM**, causando erro `Cannot modify header information - headers already sent`.
- Nomear métodos em `snake_case` (ex.: `get_user_by_id()`) ou constantes em `camelCase`.

## 14. Quando Utilizar

- **Sempre**, em 100% dos projetos PHP modernos.

## 15. Quando Não Utilizar

- Apenas quando houver restrição de compatibilidade binária/API pública em código legado pré-PSR que não possa quebrar nomes de métodos existentes.

## 16. Relação com Outras PSRs

- **Estendida por:** [PSR-2](../psr-2-coding-style-guide/README.md) *(Deprecated)*, [PSR-12](../psr-12-extended-coding-style/README.md) e **PER Coding Style**.
- **Complementa:** [PSR-4](../psr-4-autoloading-standard/README.md) para mapeamento de classes e arquivos.

## 17. Bibliotecas e Implementações Conhecidas

- `squizlabs/php_codesniffer` (ruleset `PSR1`).
- `friendsofphp/php-cs-fixer` (incluído no conjunto `@PSR12`).

## 18. Como Executar os Exemplos

```bash
composer run psr-1:basic
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-1-basic-coding-standard/tests
```
