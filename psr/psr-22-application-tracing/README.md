# PSR-22: Application Tracing

> **Status: Draft** — Proposta em estágio inicial de rascunho (*Draft*) no PHP-FIG. **Não existem interfaces oficiais aprovadas nem pacote `psr/*` publicado.** No ecossistema PHP atual, o padrão de observabilidade amplamente adotado é o **OpenTelemetry PHP**.

## 1. Identificação e Nome Oficial

- **Número:** PSR-22
- **Nome Oficial:** Application Tracing

## 2. Status Atual

**Draft** (editor: Adam Allport; sponsor: Alessandro Chitolina).

## 3. Data de Publicação

- **Não publicada** (proposta em estado *Draft*).

## 4. Link para a Especificação Oficial

- Proposta Oficial (GitHub `php-fig/fig-standards`): [https://github.com/php-fig/fig-standards/blob/master/proposed/tracing.md](https://github.com/php-fig/fig-standards/blob/master/proposed/tracing.md)
- Índice PHP-FIG: [https://www.php-fig.org/psr/](https://www.php-fig.org/psr/)

## 5. Qual Problema Resolve

Busca padronizar uma interface de **instrumentação e tracing distribuído (APM)** para que frameworks, bibliotecas (clientes HTTP, drivers de banco, filas) e provedores de APM (Datadog, New Relic, Sentry, Jaeger, Grafana Tempo) interoperem sem instrumentação proprietária acoplada a cada fornecedor.

## 6. Por que Esse Padrão Foi Criado

Bibliotecas PHP frequentemente precisam criar *spans* de execução (ex.: tempo de uma query SQL ou chamada HTTP PSR-18) e propagar contexto de trace entre serviços. Sem uma interface comum, provedores de APM recorriam a extensões C invasivas ou SDKs proprietários incompatíveis entre si.

## 7. Conceitos Fundamentais

O rascunho oficial da PSR-22 define três atores principais:

- **Framework:** framework ou microframework que executa o código da aplicação (ex.: Symfony, Laravel, Slim).
- **Library:** qualquer pacote de terceiros que adiciona funcionalidades (clientes HTTP, ORMs, manipuladores de imagem).
- **Provider:** provedor ou ferramenta de APM que coleta e exporta os traces via pacote Composer.

Conceitos centrais do domínio de *Application Tracing*: **Traces**, **Spans** (operações com início, duração, atributos, status e eventos) e **Context Propagation** (W3C `traceparent` em cabeçalhos HTTP).

## 8. Interfaces e Contratos Envolvidos

**Ainda não publicados oficialmente.** O rascunho em `php-fig/fig-standards/proposed/tracing.md` ainda possui seções `TBD` e não há pacote `psr/*` no Packagist. Por rigor técnico, **não inventamos interfaces fictícias**.

## 9. Explicação Detalhada dos Métodos

Não aplicável enquanto a proposta permanecer em estágio *Draft* sem contratos congelados.

## 10. Exemplos Práticos

Enquanto a PSR-22 não chega à aprovação, o padrão aberto da indústria CNCF para tracing em PHP é o **OpenTelemetry (`open-telemetry/api` + `open-telemetry/sdk`)**, que separa a API de instrumentação (semelhante ao papel dos pacotes `psr/*`) da implementação do coletor/exportador OTLP.

## 11. Casos de Uso Reais

- Rastreamento distribuído ponta a ponta entre microserviços PHP, filas e bancos de dados.
- Diagnóstico de latência (gargalos de N+1, chamadas externas lentas em clientes PSR-18).

## 12. Boas Práticas

- Adote o padrão **W3C Trace Context** (`traceparent` / `tracestate`) na propagação de contexto entre serviços HTTP.
- Correlacione `trace_id` e `span_id` nos logs estruturados **PSR-3** para unificar logs e traces.

## 13. Erros Comuns

- Confundir *logging* (PSR-3 — eventos discretos) com *tracing distribuído* (PSR-22 / OpenTelemetry — grafo causal de spans com duração e contexto distribuído).
- Acoplar bibliotecas reutilizáveis diretamente ao SDK proprietário de um único fornecedor de APM.

## 14. Quando Utilizar

- Acompanhe o andamento da proposta no PHP-FIG; para projetos reais hoje, utilize **OpenTelemetry PHP** (`open-telemetry/api`).

## 15. Quando Não Utilizar

- Não dependa de rascunhos instáveis da PSR-22 em produção.

## 16. Relação com Outras PSRs

- **[PSR-3](../psr-3-logger-interface/README.md):** logs correlacionados com `trace_id` e `span_id`.
- **[PSR-15](../psr-15-http-handlers/README.md) e [PSR-18](../psr-18-http-client/README.md):** pontos naturais de entrada e saída para criação e propagação de spans HTTP.

## 17. Bibliotecas e Implementações Conhecidas

Alternativas estáveis atuais no ecossistema PHP:

- **OpenTelemetry PHP** (`open-telemetry/api`, `open-telemetry/sdk`)
- **Sentry PHP** (`sentry/sentry`)
- **Datadog PHP Tracer** / **New Relic PHP Agent**

## 18. Como Executar os Exemplos

Esta PSR está em estado **Draft** e não possui contratos executáveis oficiais.

## 19. Como Executar os Testes

Não se aplica (especificação ainda em elaboração).
