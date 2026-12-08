# PHP Standards — PSR na Prática (`php-standards`)

Documentação técnica completa, exemplos executáveis progressivos e testes automatizados de **todas as 23 PHP Standards Recommendations (PSRs)** publicadas pelo [PHP-FIG (PHP Framework Interop Group)](https://www.php-fig.org/psr/), desenvolvidos em **PHP 8.5** sem acoplamento a frameworks.

## Objetivos

- Documentar **todas** as PSRs oficiais (PSR-0 a PSR-22), incluindo padrões *Accepted*, *Deprecated*, *Draft* e *Abandoned*, com status fiel ao índice oficial do PHP-FIG.
- Explicar o propósito arquitetural, os contratos oficiais (`psr/*`) e os problemas que cada padrão resolve.
- Fornecer exemplos práticos, executáveis e progressivos (**Básico**, **Intermediário** e **Avançado**) em cenários reais (autenticação, API REST, cache, logging, eventos, comunicação HTTP, HATEOAS, relógio determinístico).
- Demonstrar interoperabilidade real combinando implementações didáticas próprias com bibliotecas estabelecidas (`monolog/monolog` e `nyholm/psr7`).
- Integrar múltiplas PSRs em cenários compostos e em uma API REST completa sem frameworks.
- Garantir qualidade profissional com `declare(strict_types=1);`, estilo **PSR-12** (PHP-CS-Fixer), análise estática **PHPStan nível 9** e testes automatizados em **PHPUnit 13**.

## Requisitos

- **PHP 8.5+**
- **Composer 2+**

## Como Instalar

```bash
git clone https://github.com/<seu-usuario>/php-standards.git
cd php-standards
composer install
```

## Como Executar Verificações e Exemplos

### Suíte completa de qualidade

```bash
composer check          # Valida todos os composer.json + PSR-12 + PHPStan nível 9 + PHPUnit
composer test           # Executa todos os testes automatizados (PHPUnit)
composer analyse        # Executa análise estática (PHPStan nível 9)
composer format:check   # Verifica formatação PSR-12 (PHP-CS-Fixer --dry-run)
composer format         # Aplica correções automáticas de estilo (PHP-CS-Fixer)
```

### Executar exemplos individualmente via Composer

```bash
# Exemplos por PSR
composer run psr-0:demo
composer run psr-1:basic
composer run psr-3:basic
composer run psr-3:intermediate
composer run psr-3:advanced
composer run psr-4:basic
composer run psr-4:intermediate
composer run psr-6:basic
composer run psr-6:intermediate
composer run psr-6:advanced
composer run psr-7:basic
composer run psr-7:intermediate
composer run psr-7:advanced
composer run psr-11:basic
composer run psr-11:intermediate
composer run psr-11:advanced
composer run psr-12:basic
composer run psr-13:basic
composer run psr-13:intermediate
composer run psr-13:advanced
composer run psr-14:basic
composer run psr-14:intermediate
composer run psr-14:advanced
composer run psr-15:basic
composer run psr-15:intermediate
composer run psr-15:advanced
composer run psr-16:basic
composer run psr-16:intermediate
composer run psr-16:advanced
composer run psr-17:basic
composer run psr-17:intermediate
composer run psr-17:advanced
composer run psr-18:basic
composer run psr-18:intermediate
composer run psr-18:advanced
composer run psr-20:basic
composer run psr-20:intermediate
composer run psr-20:advanced

# Integrações e aplicação real
composer run integration:logger-container
composer run integration:cache-bridge
composer run integration:http-pipeline
composer run integration:http-client
composer run integration:events-logging
composer run integration:clock
composer run real-world:rest-api
```

## Documentação Conceitual (`docs/`)

- [Introdução ao Projeto](docs/introduction.md)
- [O que é o PHP-FIG (PSRs, Ciclo de Vida e PERs)](docs/php-fig.md)
- [Panorama Geral das PSRs](docs/psr-overview.md)
- [Matriz de Compatibilidade (PHP 8.5 & `psr/*`)](docs/compatibility.md)
- [Glossário Técnico](docs/glossary.md)

## Índice Oficial de Todas as PSRs (PSR-0 a PSR-22)

Dados verificados diretamente em [https://www.php-fig.org/psr/](https://www.php-fig.org/psr/):

| PSR | Nome | Status | Pacote Oficial / Observação | Documentação |
| :--- | :--- | :--- | :--- | :--- |
| **PSR-0** | Autoloading Standard | **Deprecated** | Substituída por PSR-4 | [Documentação](psr/psr-0-autoloading-standard/README.md) |
| **PSR-1** | Basic Coding Standard | **Accepted** | Convenções básicas de código | [Documentação](psr/psr-1-basic-coding-standard/README.md) |
| **PSR-2** | Coding Style Guide | **Deprecated** | Substituída por PSR-12 | [Documentação](psr/psr-2-coding-style-guide/README.md) |
| **PSR-3** | Logger Interface | **Accepted** | `psr/log` (`^3.0`) | [Documentação](psr/psr-3-logger-interface/README.md) |
| **PSR-4** | Autoloading Standard | **Accepted** | Substitui PSR-0 | [Documentação](psr/psr-4-autoloading-standard/README.md) |
| **PSR-5** | PHPDoc Standard | **Draft** | Proposta em elaboração | [Documentação](psr/psr-5-phpdoc-standard/README.md) |
| **PSR-6** | Caching Interface | **Accepted** | `psr/cache` (`^3.0`) | [Documentação](psr/psr-6-caching-interface/README.md) |
| **PSR-7** | HTTP Message Interface | **Accepted** | `psr/http-message` (`^2.0`) | [Documentação](psr/psr-7-http-message-interface/README.md) |
| **PSR-8** | Huggable Interface | **Abandoned** | Proposta histórica arquivada | [Documentação](psr/psr-8-huggable-interface/README.md) |
| **PSR-9** | Security Advisories | **Abandoned** | Substituída na prática por `composer audit` / OSV | [Documentação](psr/psr-9-security-advisories/README.md) |
| **PSR-10** | Security Reporting Process | **Abandoned** | Substituída na prática por `SECURITY.md` / RFC 9116 | [Documentação](psr/psr-10-security-reporting-process/README.md) |
| **PSR-11** | Container Interface | **Accepted** | `psr/container` (`^2.0`) | [Documentação](psr/psr-11-container-interface/README.md) |
| **PSR-12** | Extended Coding Style Guide | **Accepted** | Substitui PSR-2; evoluída pelo PER Coding Style | [Documentação](psr/psr-12-extended-coding-style/README.md) |
| **PSR-13** | Hypermedia Links | **Accepted** | `psr/link` (`^2.0`) | [Documentação](psr/psr-13-hypermedia-links/README.md) |
| **PSR-14** | Event Dispatcher | **Accepted** | `psr/event-dispatcher` (`^1.0`) | [Documentação](psr/psr-14-event-dispatcher/README.md) |
| **PSR-15** | HTTP Handlers | **Accepted** | `psr/http-server-handler` + `psr/http-server-middleware` | [Documentação](psr/psr-15-http-handlers/README.md) |
| **PSR-16** | Simple Cache | **Accepted** | `psr/simple-cache` (`^3.0`) | [Documentação](psr/psr-16-simple-cache/README.md) |
| **PSR-17** | HTTP Factories | **Accepted** | `psr/http-factory` (`^1.1`) | [Documentação](psr/psr-17-http-factories/README.md) |
| **PSR-18** | HTTP Client | **Accepted** | `psr/http-client` (`^1.0`) | [Documentação](psr/psr-18-http-client/README.md) |
| **PSR-19** | PHPDoc tags | **Draft** | Complementa PSR-5 | [Documentação](psr/psr-19-phpdoc-tags/README.md) |
| **PSR-20** | Clock | **Accepted** | `psr/clock` (`^1.0`) | [Documentação](psr/psr-20-clock/README.md) |
| **PSR-21** | Internationalization | **Draft** | Especificação em elaboração (`TBD`) | [Documentação](psr/psr-21-internationalization/README.md) |
| **PSR-22** | Application Tracing | **Draft** | Especificação em elaboração (`TBD`) | [Documentação](psr/psr-22-application-tracing/README.md) |

> **Resumo:** 14 *Accepted*, 2 *Deprecated*, 4 *Draft* e 3 *Abandoned* (**23 PSRs**). Para detalhes sobre a evolução da PSR-12 para o **PER Coding Style (PER-CS)**, consulte [docs/php-fig.md](docs/php-fig.md).

## Exemplos de Integração e Aplicação Real

| Cenário | PSRs Envolvidas | Comando | Documentação |
| :--- | :--- | :--- | :--- |
| Logger via Container DI | PSR-3 + PSR-11 | `composer run integration:logger-container` | [README](examples/integration/psr-3-psr-11-logger-container/README.md) |
| Bridge de Cache (Adapter) | PSR-6 + PSR-16 | `composer run integration:cache-bridge` | [README](examples/integration/psr-6-psr-16-cache-bridge/README.md) |
| Pipeline HTTP (Didático & Nyholm) | PSR-7 + PSR-15 + PSR-17 | `composer run integration:http-pipeline` | [README](examples/integration/psr-7-psr-15-psr-17-http-pipeline/README.md) |
| Cliente HTTP com Retry & Nyholm | PSR-18 + PSR-17 | `composer run integration:http-client` | [README](examples/integration/psr-18-psr-17-http-client/README.md) |
| Eventos de Domínio + Auditoria | PSR-14 + PSR-3 | `composer run integration:events-logging` | [README](examples/integration/psr-14-psr-3-events-logging/README.md) |
| Expiração Determinística de Cache | PSR-20 + PSR-6 + PSR-16 | `composer run integration:clock` | [README](examples/integration/psr-20-deterministic-clock/README.md) |
| **Mini API REST de Pedidos (sem framework)** | **PSR-3, 7, 11, 13, 14, 15, 16, 17, 20** | `composer run real-world:rest-api` | [README](examples/real-world/order-api/README.md) |

## Tecnologias Utilizadas

- **Linguagem:** PHP 8.5 (`declare(strict_types=1);`, tipagem completa)
- **Gerenciador de Pacotes:** Composer 2 (PSR-4 autoload)
- **Contratos Oficiais:** `psr/log`, `psr/cache`, `psr/http-message`, `psr/container`, `psr/link`, `psr/event-dispatcher`, `psr/http-server-handler`, `psr/http-server-middleware`, `psr/simple-cache`, `psr/http-factory`, `psr/http-client`, `psr/clock`
- **Bibliotecas de Interoperabilidade Didática:** `monolog/monolog`, `nyholm/psr7`
- **Testes:** PHPUnit 13
- **Análise Estática:** PHPStan 2 (nível 9)
- **Estilo de Código:** PHP-CS-Fixer (`@PSR12`)
- **CI/CD:** GitHub Actions (`.github/workflows/ci.yml`)

## Como Contribuir

1. Faça um fork do repositório e crie uma branch descritiva (`feat/...`, `docs/...`, `fix/...`).
2. Mantenha `declare(strict_types=1);`, tipagem explícita e estilo **PSR-12**.
3. Garanta que novos comportamentos possuam testes em PHPUnit.
4. Execute `composer check` antes de abrir o Pull Request — todas as validações precisam passar sem erros.
5. Utilize [Conventional Commits](https://www.conventionalcommits.org/) (`feat(scope): ...`, `docs(scope): ...`, `test(scope): ...`).

## Licença

Distribuído sob a licença **MIT**. Consulte o arquivo [LICENSE](LICENSE) para mais detalhes.
