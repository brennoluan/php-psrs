# PSR-11: Container Interface

## 1. Identificação e Nome Oficial

- **Número:** PSR-11
- **Nome Oficial:** Container Interface

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Fevereiro de 2017 (`psr/container` v1.0.0 publicada em 2017-02-14; v2.0.2 em 2021-11-05)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-11/](https://www.php-fig.org/psr/psr-11/)
- Meta Document: [https://www.php-fig.org/psr/psr-11/meta/](https://www.php-fig.org/psr/psr-11/meta/)
- Pacote Oficial: [`psr/container`](https://packagist.org/packages/psr/container) (`^2.0`)

## 5. Qual Problema Resolve

Fornece uma interface comum para **leitura de entradas** em containers de Injeção de Dependências (DI), permitindo que roteadores, microframeworks e bibliotecas consumam serviços registrados sem acoplar-se a um container específico (PHP-DI, Symfony DI, League Container, Laminas ServiceManager).

## 6. Por que Esse Padrão Foi Criado

Cada framework PHP possuía uma API distinta para obter serviços (`get()`, `make()`, `resolve()`, `offsetGet()`). A PSR-11 unificou a interface de leitura (`get`/`has`) e padronizou as exceções de resolução, deixando intencionalmente de fora o formato de **registro/configuração** (onde os containers inovam).

## 7. Conceitos Fundamentais

1. **Somente leitura no contrato:** a PSR-11 define como **buscar** serviços (`get`, `has`), não como defini-los.
2. **Semântica de `has()`:** retorna `true` se o container puder retornar uma entrada para o `$id`; retorna `false` caso contrário. Atenção: `has($id) === true` não garante que `get($id)` não lançará `ContainerExceptionInterface` (por exemplo, por erro de dependência circular).
3. **Hierarquia de exceções:**
   - `NotFoundExceptionInterface` estende `ContainerExceptionInterface` e DEVE ser lançada quando o `$id` não existir.
   - `ContainerExceptionInterface` DEVE ser lançada para qualquer outro erro durante a resolução.
4. **Injeção de Dependências vs. Service Locator:** a própria documentação oficial (Meta Document) recomenda que classes de domínio recebam suas dependências diretamente no construtor, restringindo o uso direto de `ContainerInterface` à camada de composição/bootstrap/factories.

## 8. Interfaces e Contratos Envolvidos

Fornecidos pelo pacote oficial **`psr/container:^2.0`**:

- `Psr\Container\ContainerInterface`
- `Psr\Container\ContainerExceptionInterface` (estende `\Throwable`)
- `Psr\Container\NotFoundExceptionInterface` (estende `ContainerExceptionInterface`)

## 9. Explicação Detalhada dos Métodos

Em `Psr\Container\ContainerInterface`:

- `get(string $id)` — localiza uma entrada do container pelo identificador `$id` e a retorna. Lança `NotFoundExceptionInterface` se não encontrada ou `ContainerExceptionInterface` em caso de falha na instanciação.
- `has(string $id): bool` — retorna `true` se o container possuir ou puder resolver a entrada identificada por `$id`, ou `false` caso contrário.

## 10. Exemplos Práticos

- **Implementações didáticas:** [`SimpleContainer`](src/Implementations/SimpleContainer.php) (singletons, factories e detecção de ciclo) e [`AutowiringContainer`](src/Implementations/AutowiringContainer.php) (resolução via Reflection).
- **Básico:** [`examples/basic/service_container.php`](examples/basic/service_container.php) — registro explícito de serviços.
- **Intermediário:** [`examples/intermediate/autowiring_container.php`](examples/intermediate/autowiring_container.php) — resolução automática de construtores com vínculo de interface.
- **Avançado:** [`examples/advanced/modular_application_bootstrap.php`](examples/advanced/modular_application_bootstrap.php) — bootstrap modular e tratamento de `NotFoundExceptionInterface`.

## 11. Casos de Uso Reais

- Roteadores HTTP que resolvem controllers/handlers (PSR-15) sob demanda a partir de um `ContainerInterface`.
- Bootstrap de aplicações CLI, APIs REST e workers onde módulos distintos registram suas fábricas.

## 12. Boas Práticas

- **Não injete o `ContainerInterface` em serviços de domínio** (anti-padrão *Service Locator*); injete as dependências reais no construtor.
- Use nomes de interfaces (FQCN, ex.: `Psr\Log\LoggerInterface::class`) como identificadores de serviços.
- Detecte ciclos de dependência e envolva falhas internas em `ContainerExceptionInterface`.

## 13. Erros Comuns

- Passar `$container` para dentro de entidades, repositórios ou serviços de negócio, ocultando dependências reais e dificultando testes.
- Lançar `\RuntimeException` crua quando um serviço não existe, em vez de uma classe que implemente `Psr\Container\NotFoundExceptionInterface`.

## 14. Quando Utilizar

- Em roteadores, middlewares, fábricas de composição (*Composition Root*) e bibliotecas que precisam instanciar serviços fornecidos pela aplicação hospedeira.

## 15. Quando Não Utilizar

- Como substituto de injeção explícita por construtor dentro de regras de negócio.

## 16. Relação com Outras PSRs

- **[PSR-3](../psr-3-logger-interface/README.md):** registro de `LoggerInterface::class` no container.
- **[PSR-14](../psr-14-event-dispatcher/README.md):** listeners preguiçosos (*lazy listeners*) podem ser resolvidos via PSR-11.
- **[PSR-15](../psr-15-http-handlers/README.md):** instanciação de middlewares e handlers HTTP no bootstrap.

## 17. Bibliotecas e Implementações Conhecidas

- **PHP-DI** (`php-di/php-di`)
- **Symfony DependencyInjection** (`symfony/dependency-injection`)
- **League Container** (`league/container`)
- **Laminas ServiceManager** (`laminas/laminas-servicemanager`)

## 18. Como Executar os Exemplos

```bash
composer run psr-11:basic
composer run psr-11:intermediate
composer run psr-11:advanced
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-11-container-interface/tests
```
