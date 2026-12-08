# PSR-4: Autoloading Standard

## 1. Identificação e Nome Oficial

- **Número:** PSR-4
- **Nome Oficial:** Autoloading Standard

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Dezembro de 2013

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-4/](https://www.php-fig.org/psr/psr-4/)
- Meta Document: [https://www.php-fig.org/psr/psr-4/meta/](https://www.php-fig.org/psr/psr-4/meta/)

## 5. Qual Problema Resolve

Permite mapear prefixos de namespaces diretamente para diretórios base no sistema de arquivos, eliminando a árvore profunda de diretórios vazios imposta pela PSR-0 e removendo a regra legada de sublinhados (`_`) no nome das classes.

## 6. Por que Esse Padrão Foi Criado

Após a consolidação do Composer e dos namespaces nativos do PHP 5.3+, a estrutura de diretórios da PSR-0 (como `vendor/acme/billing/src/Acme/Billing/Invoice.php`) revelou-se redundante. A PSR-4 simplificou o layout para `vendor/acme/billing/src/Invoice.php`, mantendo total interoperabilidade entre autoloaders.

## 7. Conceitos Fundamentais

Um *Fully Qualified Class Name* tem a forma:

```text
\<NamespaceName>(\<SubNamespaceNames>)*\<ClassName>
```

Regras normativas:

1. Todo FQCN DEVE possuir um namespace de nível superior (*vendor namespace*).
2. Um **prefixo de namespace** (um ou mais segmentos iniciais) mapeia para pelo menos um **diretório base**.
3. Sub-namespaces após o prefixo correspondem a subdiretórios dentro do diretório base (sensíveis a maiúsculas/minúsculas).
4. O nome da classe final corresponde ao nome do arquivo `.php` exatamente com o mesmo *casing*.
5. **Sublinhados (`_`) não têm significado especial** em nenhuma parte do FQCN.
6. Implementações de autoloader **NÃO DEVEM lançar exceções**, **NÃO DEVEM disparar erros** e **NÃO DEVEM retornar valor** no callback registrado.

## 8. Interfaces e Contratos Envolvidos

A PSR-4 não define interfaces PHP nem pacote oficial `psr/*`. É uma especificação de mapeamento entre namespaces e sistema de arquivos, implementada nativamente pelo Composer (`autoload.psr-4`).

## 9. Explicação Detalhada dos Métodos

Na implementação didática [`Psr4Autoloader`](src/Implementations/Psr4Autoloader.php):

- `addNamespace(string $prefix, string $baseDirectory, bool $prepend = false): void` — associa um prefixo de namespace a um diretório base (suporta múltiplos diretórios de fallback).
- `resolveFilePath(string $class): ?string` — aplica o algoritmo da PSR-4 buscando do prefixo mais específico para o mais genérico até encontrar o arquivo `.php`.
- `loadClass(string $class): void` — callback para `spl_autoload_register()`, respeitando a regra de não lançar exceções nem retornar valor.
- `register(): void` / `unregister(): void` — registra e remove o autoloader da pilha SPL.

## 10. Exemplos Práticos

- **Básico:** [`examples/basic/custom_autoloader.php`](examples/basic/custom_autoloader.php) — carrega a classe `Invoice` usando apenas nosso `Psr4Autoloader`, sem o autoloader do Composer.
- **Intermediário:** [`examples/intermediate/multi_prefix_loader.php`](examples/intermediate/multi_prefix_loader.php) — demonstra múltiplos prefixos, diretórios de fallback e comportamento seguro para classes inexistentes.

## 11. Casos de Uso Reais

- Configuração de projetos e bibliotecas no `composer.json`:

```json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    },
    "autoload-dev": {
        "psr-4": {
            "App\\Tests\\": "tests/"
        }
    }
}
```

- Sistemas de plugins/módulos carregados dinamicamente em tempo de execução.

## 12. Boas Práticas

- Em produção, execute sempre `composer dump-autoload --optimize --classmap-authoritative` para evitar chamadas `is_file()` em disco a cada carregamento.
- Mantenha correspondência estrita de maiúsculas/minúsculas (erros que passam despercebidos no macOS/Windows quebram no Linux).
- Declare **uma única classe/interface/trait/enum por arquivo**.

## 13. Erros Comuns

- Esquecer a barra invertida dupla no final do prefixo no `composer.json` (`"App\\"` em vez de `"App"`).
- Nome do arquivo não corresponder ao *casing* da classe (ex.: `userService.php` vs. `UserService`).
- Lançar exceção dentro de um autoloader customizado, impedindo que outros autoloaders registrados na pilha SPL sejam tentados.

## 14. Quando Utilizar

- **Sempre**, como padrão único de autoloading em projetos e bibliotecas PHP modernas.

## 15. Quando Não Utilizar

- Apenas em arquivos de funções globais puras (use `autoload.files` no Composer) ou bibliotecas legadas sem namespaces (use `autoload.classmap`).

## 16. Relação com Outras PSRs

- **Substitui:** [PSR-0](../psr-0-autoloading-standard/README.md) *(Deprecated)*.
- **Complementa:** [PSR-1](../psr-1-basic-coding-standard/README.md), que exige que classes sigam o padrão de autoloading.

## 17. Bibliotecas e Implementações Conhecidas

- **Composer (`Composer\Autoload\ClassLoader`):** implementação padrão de facto de todo o ecossistema PHP.

## 18. Como Executar os Exemplos

```bash
composer run psr-4:basic
composer run psr-4:intermediate
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-4-autoloading-standard/tests
```
