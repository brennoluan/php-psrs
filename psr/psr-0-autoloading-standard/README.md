# PSR-0: Autoloading Standard

> **Status: Deprecated** — Em **2014-10-21**, a PSR-0 foi marcada como descontinuada pelo PHP-FIG e substituída pela [**PSR-4: Autoloading Standard**](../psr-4-autoloading-standard/README.md). Não utilize PSR-0 em projetos novos.

## 1. Identificação e Nome Oficial

- **Número:** PSR-0
- **Nome Oficial:** Autoloading Standard

## 2. Status Atual

**Deprecated** (descontinuada em 21 de outubro de 2014; substituída pela **PSR-4**).

## 3. Data de Publicação

- **Aprovação inicial:** 2009 / formalizada no ciclo inicial do PHP-FIG (2012)
- **Descontinuação oficial:** 2014-10-21

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-0/](https://www.php-fig.org/psr/psr-0/)
- Meta Document: [https://www.php-fig.org/psr/psr-0/meta/](https://www.php-fig.org/psr/psr-0/meta/)

## 5. Qual Problema Resolve

Antes do Composer e dos padrões do PHP-FIG, cada framework PHP (Zend Framework 1, PEAR, Doctrine 1, Symfony 1) possuía uma convenção própria para mapear nomes de classes em caminhos de arquivos. A PSR-0 estabeleceu a primeira convenção interoperável de autoloading compatível tanto com namespaces do PHP 5.3 quanto com classes legadas baseadas em sublinhados (`Vendor_Package_Class`).

## 6. Por que Esse Padrão Foi Criado

Foi o padrão inaugural que deu origem ao próprio PHP-FIG. O objetivo era definir o menor denominador comum para que um único autoloader (`SplClassLoader`) conseguisse carregar classes de múltiplos projetos simultaneamente, reduzindo chamadas manuais de `require_once`.

## 7. Conceitos Fundamentais

Regras obrigatórias da especificação PSR-0:

1. Um *Fully Qualified Namespace and Class* deve ter a estrutura `\<Vendor Name>\(<Namespace>\)*<Class Name>`.
2. Cada namespace deve possuir um namespace raiz (*Vendor Name*).
3. Cada separador de namespace `\` é convertido em `DIRECTORY_SEPARATOR` ao carregar do sistema de arquivos.
4. **Cada caractere `_` no nome da classe (`CLASS NAME`)** é convertido em `DIRECTORY_SEPARATOR`. O caractere `_` no nome do **namespace** não tem significado especial.
5. O nome do arquivo resultante deve terminar em `.php` e corresponder exatamente em maiúsculas/minúsculas (*case-sensitive*).

## 8. Interfaces e Contratos Envolvidos

A PSR-0 não define interfaces PHP nem pacote oficial no Packagist. Ela especifica exclusivamente convenções de nomenclatura e mapeamento de diretórios.

## 9. Explicação Detalhada dos Métodos

Não existem métodos normativos na especificação. No exemplo didático [`Psr0PathResolver`](src/Examples/Psr0PathResolver.php), implementamos `resolveRelativePath(string $fullyQualifiedClassName): string` para ilustrar o algoritmo de resolução oficial:

| FQCN | Caminho Relativo PSR-0 |
| :--- | :--- |
| `\Doctrine\Common\IsolatedClassLoader` | `Doctrine/Common/IsolatedClassLoader.php` |
| `\namespace\package\Class_Name` | `namespace/package/Class/Name.php` |
| `\namespace\package_name\Class_Name` | `namespace/package_name/Class/Name.php` |

## 10. Exemplos Práticos

- **Básico (comparativo histórico):** [`examples/basic/legacy_autoload_demo.php`](examples/basic/legacy_autoload_demo.php) — executa a resolução de caminhos oficiais da PSR-0 usando `Psr0PathResolver`.

## 11. Casos de Uso Reais

- **Migração de sistemas legados:** compreender o comportamento do autoload `"psr-0"` ao modernizar aplicações antigas (PHP 5.x/7.x) para `"psr-4"` no `composer.json`.
- **Manutenção de bibliotecas históricas** ainda presentes em sistemas corporativos antigos.

## 12. Boas Práticas

- **Migre para PSR-4** sempre que possível: elimine diretórios redundantes (`src/Vendor/Package/...` → `src/...`).
- Nunca misture classes com `_` esperando separação automática de subdiretórios em código moderno.

## 13. Erros Comuns

- **Diretórios excessivamente profundos:** na PSR-0, o prefixo do namespace precisa ser replicado fisicamente no disco (`src/Acme/Billing/Invoice.php` em vez de mapear `Acme\Billing\` para `src/`).
- **Confundir `_` em namespace vs. classe:** somente `_` no nome da classe virava diretório.
- **Usar `"psr-0"` no Composer em projetos novos:** gera estruturas verbosas e está marcado como *deprecated*.

## 14. Quando Utilizar

- Apenas ao manter ou migrar código legado que ainda depende de mapeamento `"psr-0"`.

## 15. Quando Não Utilizar

- **Em qualquer projeto novo ou em evolução ativa.** Utilize sempre a **PSR-4**.

## 16. Relação com Outras PSRs

- **Substituída por:** [PSR-4 (Autoloading Standard)](../psr-4-autoloading-standard/README.md), que removeu o tratamento especial de `_` e eliminou a necessidade de espelhar o prefixo de namespace em diretórios vazios.
- **Relacionada com:** [PSR-1 (Basic Coding Standard)](../psr-1-basic-coding-standard/README.md), que originalmente referenciava PSR-0 e passou a recomendar PSR-4.

## 17. Bibliotecas e Implementações Conhecidas

- **Composer (`autoload.psr-0`):** ainda mantém suporte por retrocompatibilidade, mas recomenda oficialmente `autoload.psr-4`.
- **SplClassLoader (histórico):** implementação de referência publicada junto à especificação original.

## 18. Como Executar os Exemplos

A partir da raiz do repositório:

```bash
composer run psr-0:demo
```

Ou diretamente via PHP:

```bash
php psr/psr-0-autoloading-standard/examples/basic/legacy_autoload_demo.php
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-0-autoloading-standard/tests
```
