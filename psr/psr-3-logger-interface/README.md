# PSR-3: Logger Interface

## 1. Identificação e Nome Oficial

- **Número:** PSR-3
- **Nome Oficial:** Logger Interface

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Dezembro de 2012 (`psr/log` v1.0.0 publicada em 2012-12-21; v3.0.2 em 2024-09-11)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-3/](https://www.php-fig.org/psr/psr-3/)
- Meta Document: [https://www.php-fig.org/psr/psr-3/meta/](https://www.php-fig.org/psr/psr-3/meta/)
- Pacote Oficial: [`psr/log`](https://packagist.org/packages/psr/log) (`^3.0`)

## 5. Qual Problema Resolve

Permite que bibliotecas e aplicações registrem mensagens de log de maneira padronizada sem acoplar o código de domínio a um mecanismo específico (arquivo, console, Monolog, Sentry, CloudWatch, Graylog).

## 6. Por que Esse Padrão Foi Criado

Antes da PSR-3, cada biblioteca definia sua própria abstração de logger ou dependia de soluções globais (`error_log`), tornando extremamente difícil unificar logs de múltiplos pacotes em uma aplicação real.

## 7. Conceitos Fundamentais

1. **Oito níveis de severidade da RFC 5424:** `emergency`, `alert`, `critical`, `error`, `warning`, `notice`, `info` e `debug` (constantes em `Psr\Log\LogLevel`).
2. **Interpolação de placeholders:** chaves `{foo}` na mensagem DEVEM ser substituídas pelo valor correspondente em `$context['foo']` quando o valor for escalar, `null` ou implementar `\Stringable`.
3. **Chave reservada `'exception'`:** objetos `\Throwable` DEVEM ser passados em `$context['exception']` para preservar *stack trace* e metadados estruturados.
4. **Validação de nível:** chamar `log()` com um nível desconhecido DEVE lançar `Psr\Log\InvalidArgumentException`.
5. **Null Object Pattern:** o pacote oficial fornece `Psr\Log\NullLogger` para tornar o logger opcional sem verificações `if ($this->logger !== null)`.

## 8. Interfaces e Contratos Envolvidos

Fornecidos pelo pacote oficial **`psr/log:^3.0`**:

- `Psr\Log\LoggerInterface` — contrato principal de logging.
- `Psr\Log\LoggerAwareInterface` — contrato para classes que aceitam injeção via `setLogger()`.
- `Psr\Log\LoggerAwareTrait` — trait utilitário para `LoggerAwareInterface`.
- `Psr\Log\AbstractLogger` — classe abstrata que delega os 8 métodos de conveniência para `log()`.
- `Psr\Log\NullLogger` — implementação *no-op* segura.
- `Psr\Log\LogLevel` — constantes dos 8 níveis RFC 5424.
- `Psr\Log\InvalidArgumentException` — exceção padrão para níveis inválidos.

## 9. Explicação Detalhada dos Métodos

Em `Psr\Log\LoggerInterface`:

- `emergency(string|\Stringable $message, array $context = []): void` — sistema inutilizável.
- `alert(string|\Stringable $message, array $context = []): void` — ação imediata necessária (ex.: banco fora do ar, ataque de força bruta).
- `critical(string|\Stringable $message, array $context = []): void` — condições críticas (ex.: componente essencial indisponível).
- `error(string|\Stringable $message, array $context = []): void` — erros em tempo de execução que precisam ser monitorados.
- `warning(string|\Stringable $message, array $context = []): void` — ocorrências excepcionais que não são erros (ex.: uso de API depreciada, tentativa de login inválida).
- `notice(string|\Stringable $message, array $context = []): void` — eventos normais, mas significativos.
- `info(string|\Stringable $message, array $context = []): void` — eventos operacionais interessantes (login bem-sucedido, logs SQL).
- `debug(string|\Stringable $message, array $context = []): void` — informações detalhadas para depuração.
- `log($level, string|\Stringable $message, array $context = []): void` — método genérico que aceita qualquer nível RFC 5424.

## 10. Exemplos Práticos

- **Implementações didáticas:** [`InMemoryLogger`](src/Implementations/InMemoryLogger.php) e [`ConsoleLogger`](src/Implementations/ConsoleLogger.php).
- **Básico:** [`examples/basic/console_logger.php`](examples/basic/console_logger.php) — níveis, filtragem e interpolação.
- **Intermediário:** [`examples/intermediate/auth_service_logging.php`](examples/intermediate/auth_service_logging.php) — [`AuthenticationService`](src/Examples/AuthenticationService.php) registrando falhas e bloqueio de conta via `LoggerInterface`.
- **Avançado:** [`examples/advanced/monolog_interop.php`](examples/advanced/monolog_interop.php) — substituição transparente por **Monolog 3** sem alterar uma linha do serviço de domínio.

## 11. Casos de Uso Reais

- Auditoria de autenticação e segurança.
- Observabilidade de APIs HTTP e filas assíncronas.
- Bibliotecas SDK que aceitam `?LoggerInterface` (default `new NullLogger()`) para o consumidor escolher onde gravar logs.

## 12. Boas Práticas

- Prefira sempre **injeção por construtor** com `LoggerInterface $logger = new NullLogger()`.
- Use placeholders `{userId}` em vez de interpolar strings com `sprintf` antes do log — permite indexação estruturada em ferramentas como ELK/Datadog e evita custo quando o nível é filtrado.
- Nunca logue senhas, tokens, números de cartão ou segredos no `$context`.

## 13. Erros Comuns

- Estreitar o tipo de `$level` para `string` ao implementar `log()` na `psr/log:^3.0` (causa erro fatal de assinatura em PHP 8+ por incompatibilidade com `LoggerInterface::log($level, ...)`).
- Passar exceções convertidas para string (`$e->getMessage()`) em vez de `['exception' => $e]`.
- Usar `error()` para tudo, perdendo a distinção semântica entre `warning`, `error`, `critical` e `alert`.

## 14. Quando Utilizar

- Sempre que sua classe, biblioteca ou serviço precisar emitir telemetria textual ou registros de diagnóstico/auditoria.

## 15. Quando Não Utilizar

- Para **métricas numéricas de séries temporais** (Prometheus/OpenTelemetry Metrics) ou **tracing distribuído** (spans — escopo da proposta PSR-22 / OpenTelemetry).

## 16. Relação com Outras PSRs

- **[PSR-11](../psr-11-container-interface/README.md):** containers de DI frequentemente resolvem `LoggerInterface::class`.
- **[PSR-14](../psr-14-event-dispatcher/README.md):** listeners podem auditar eventos de domínio via PSR-3.
- **[PSR-15](../psr-15-http-handlers/README.md):** middlewares de erro e acesso HTTP usam `LoggerInterface`.

## 17. Bibliotecas e Implementações Conhecidas

- **Monolog** (`monolog/monolog`) — implementação de referência no ecossistema PHP (utilizada no exemplo avançado).
- **Laminas Log** (`laminas/laminas-log`).
- **Yiisoft Log** (`yiisoft/log`).

## 18. Como Executar os Exemplos

```bash
composer run psr-3:basic
composer run psr-3:intermediate
composer run psr-3:advanced
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-3-logger-interface/tests
```
