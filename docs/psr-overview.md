# Panorama Completo das PSRs (PSR-0 a PSR-22)

Este documento apresenta o inventário completo e verificado de todas as **23 PSRs** listadas oficialmente em [https://www.php-fig.org/psr/](https://www.php-fig.org/psr/), agrupadas por categoria funcional e status oficial.

## Resumo por Status Oficial

- **Accepted (14):** PSR-1, PSR-3, PSR-4, PSR-6, PSR-7, PSR-11, PSR-12, PSR-13, PSR-14, PSR-15, PSR-16, PSR-17, PSR-18, PSR-20.
- **Deprecated (2):** PSR-0, PSR-2.
- **Draft (4):** PSR-5, PSR-19, PSR-21, PSR-22.
- **Abandoned (3):** PSR-8, PSR-9, PSR-10.

> Não existem PSRs publicadas acima da **PSR-22** no índice oficial do PHP-FIG.

## Índice Numérico Completo

| PSR | Nome Oficial | Status | Substituição / Relação | Pacote Oficial | Documentação Local |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **PSR-0** | Autoloading Standard | Deprecated | Substituída por PSR-4 | — | [PSR-0](../psr/psr-0-autoloading-standard/README.md) |
| **PSR-1** | Basic Coding Standard | Accepted | Base para PSR-2, PSR-12 e PER-CS | — | [PSR-1](../psr/psr-1-basic-coding-standard/README.md) |
| **PSR-2** | Coding Style Guide | Deprecated | Substituída por PSR-12 | — | [PSR-2](../psr/psr-2-coding-style-guide/README.md) |
| **PSR-3** | Logger Interface | Accepted | Interoperável com PSR-11, PSR-14, PSR-15 | `psr/log` | [PSR-3](../psr/psr-3-logger-interface/README.md) |
| **PSR-4** | Autoloading Standard | Accepted | Substitui PSR-0 | — | [PSR-4](../psr/psr-4-autoloading-standard/README.md) |
| **PSR-5** | PHPDoc Standard | Draft | Complementada por PSR-19 | — | [PSR-5](../psr/psr-5-phpdoc-standard/README.md) |
| **PSR-6** | Caching Interface | Accepted | Alternativa avançada à PSR-16 | `psr/cache` | [PSR-6](../psr/psr-6-caching-interface/README.md) |
| **PSR-7** | HTTP Message Interface | Accepted | Base para PSR-15, PSR-17, PSR-18 | `psr/http-message` | [PSR-7](../psr/psr-7-http-message-interface/README.md) |
| **PSR-8** | Huggable Interface | Abandoned | Proposta experimental/humorística | — | [PSR-8](../psr/psr-8-huggable-interface/README.md) |
| **PSR-9** | Security Advisories | Abandoned | Complementava PSR-10 | — | [PSR-9](../psr/psr-9-security-advisories/README.md) |
| **PSR-10** | Security Reporting Process | Abandoned | Complementava PSR-9 | — | [PSR-10](../psr/psr-10-security-reporting-process/README.md) |
| **PSR-11** | Container Interface | Accepted | Base para DI desacoplada | `psr/container` | [PSR-11](../psr/psr-11-container-interface/README.md) |
| **PSR-12** | Extended Coding Style Guide | Accepted | Substitui PSR-2; evoluída por PER-CS | — | [PSR-12](../psr/psr-12-extended-coding-style/README.md) |
| **PSR-13** | Hypermedia Links | Accepted | Complementa APIs HTTP (PSR-7) | `psr/link` | [PSR-13](../psr/psr-13-hypermedia-links/README.md) |
| **PSR-14** | Event Dispatcher | Accepted | Integra com PSR-3 e PSR-11 | `psr/event-dispatcher` | [PSR-14](../psr/psr-14-event-dispatcher/README.md) |
| **PSR-15** | HTTP Handlers | Accepted | Depende de PSR-7; usa PSR-17 | `psr/http-server-handler` + `psr/http-server-middleware` | [PSR-15](../psr/psr-15-http-handlers/README.md) |
| **PSR-16** | Simple Cache | Accepted | Alternativa simplificada à PSR-6 | `psr/simple-cache` | [PSR-16](../psr/psr-16-simple-cache/README.md) |
| **PSR-17** | HTTP Factories | Accepted | Cria mensagens PSR-7 | `psr/http-factory` | [PSR-17](../psr/psr-17-http-factories/README.md) |
| **PSR-18** | HTTP Client | Accepted | Envia requisições PSR-7 | `psr/http-client` | [PSR-18](../psr/psr-18-http-client/README.md) |
| **PSR-19** | PHPDoc tags | Draft | Complementa PSR-5 | — | [PSR-19](../psr/psr-19-phpdoc-tags/README.md) |
| **PSR-20** | Clock | Accepted | Tempo determinístico para cache/testes | `psr/clock` | [PSR-20](../psr/psr-20-clock/README.md) |
| **PSR-21** | Internationalization | Draft | Especificação em elaboração (TBD) | — | [PSR-21](../psr/psr-21-internationalization/README.md) |
| **PSR-22** | Application Tracing | Draft | Observabilidade/APM (em elaboração) | — | [PSR-22](../psr/psr-22-application-tracing/README.md) |

## Agrupamento por Domínio Arquitetural

### 1. Estilo de Código e Estrutura
- **PSR-1** (Basic Coding Standard)
- **PSR-2** *(Deprecated → PSR-12)*
- **PSR-12** (Extended Coding Style Guide — *evoluída por PER Coding Style*)
- **PSR-5** e **PSR-19** *(Drafts de PHPDoc)*

### 2. Carregamento de Classes (Autoloading)
- **PSR-0** *(Deprecated → PSR-4)*
- **PSR-4** (Autoloading Standard)

### 3. Ecossistema HTTP (Servidor, Cliente e Hipermídia)
- **PSR-7** (HTTP Message Interface) — núcleo imutável de requisições, respostas, URIs e streams.
- **PSR-17** (HTTP Factories) — criação desacoplada de objetos PSR-7.
- **PSR-15** (HTTP Handlers & Middleware) — pipeline de tratamento de requisições no servidor.
- **PSR-18** (HTTP Client) — envio padronizado de requisições HTTP a serviços externos.
- **PSR-13** (Hypermedia Links) — representação de links HATEOAS / RFC 8288.

### 4. Infraestrutura de Aplicação
- **PSR-3** (Logger Interface) — registro estruturado de logs segundo RFC 5424.
- **PSR-6** (Caching Interface) — cache com pools, itens e persistência diferida (*deferred*).
- **PSR-16** (Simple Cache) — cache chave-valor simplificado.
- **PSR-11** (Container Interface) — leitura padronizada de serviços em containers de DI.
- **PSR-14** (Event Dispatcher) — desacoplamento orientado a eventos.
- **PSR-20** (Clock) — abstração do relógio do sistema (`DateTimeImmutable`).

### 5. Propostas em Rascunho ou Abandonadas
- **Drafts em andamento:** PSR-5, PSR-19, PSR-21, PSR-22.
- **Histórico (Abandoned):** PSR-8, PSR-9, PSR-10.
