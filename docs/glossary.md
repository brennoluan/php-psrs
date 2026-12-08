# Glossário Técnico — Ecossistema PHP-FIG e PSRs

Termos essenciais usados nas especificações do PHP-FIG e ao longo deste repositório.

- **Autoloading:** mecanismo do PHP (`spl_autoload_register`) que carrega automaticamente o arquivo de uma classe, interface, trait ou enum no momento em que é referenciada, eliminando `require`/`include` manuais (PSR-0, PSR-4).
- **Cache Hit / Cache Miss:** em cache (PSR-6/PSR-16), *hit* indica que o item válido foi encontrado no armazenamento; *miss* indica ausência ou expiração. Em PSR-6, `CacheItemInterface::isHit()` distingue um *miss* de um valor `null` legitimamente armazenado.
- **Cache Pool:** coleção lógica de itens de cache gerenciada por `Psr\Cache\CacheItemPoolInterface` (PSR-6), permitindo operações individuais, em lote e *deferred*.
- **Clock Abstraction:** interface `Psr\Clock\ClockInterface` (PSR-20) que substitui chamadas diretas a `new DateTimeImmutable()` ou `time()`, viabilizando testes determinísticos.
- **Container (DI Container):** componente responsável por instanciar, configurar e entregar dependências de serviços. A PSR-11 padroniza apenas a leitura (`get`/`has`), não o registro de definições.
- **Deferred Cache Item:** em PSR-6, item enfileirado via `saveDeferred()` para persistência posterior em lote com `commit()`, reduzindo *round-trips* de I/O.
- **Event Dispatcher:** mediador (PSR-14) que recebe um objeto de evento, consulta um `ListenerProviderInterface` e invoca os listeners registrados em sequência.
- **FQN / FQCN (*Fully Qualified Class Name*):** nome completo de uma classe incluindo todo o namespace (ex.: `\Psr3\Implementations\InMemoryLogger`).
- **HATEOAS (*Hypermedia as the Engine of Application State*):** restrição da arquitetura REST em que respostas HTTP incluem links navegáveis para ações e recursos relacionados (PSR-13).
- **HTTP Factory:** fábrica padronizada (PSR-17) para instanciar mensagens, streams, URIs e arquivos enviados PSR-7 sem acoplar bibliotecas a uma implementação concreta.
- **HTTP Message Immutability:** princípio central da PSR-7 onde requisições, respostas e URIs são imutáveis; métodos `with*()` retornam sempre uma nova instância clonada com a alteração aplicada.
- **Interoperabilidade:** capacidade de componentes desenvolvidos por autores distintos cooperarem de forma transparente por compartilharem contratos padronizados (`psr/*`).
- **Middleware:** componente (PSR-15) que intercepta uma `ServerRequestInterface` antes e/ou depois de delegar ao `RequestHandlerInterface` seguinte (ex.: autenticação, CORS, logging, tratamento de erros).
- **Namespace Prefix:** prefixo lógico de namespace mapeado para um diretório base na PSR-4 (ex.: `Psr3\\` → `psr/psr-3-logger-interface/src/`).
- **PER (*PHP Evolving Recommendation*):** formato de recomendação viva do PHP-FIG que aceita versões incrementais ao longo do tempo (ex.: *PER Coding Style*).
- **PHPDoc / DocBlock:** comentário estruturado `/** ... */` usado para documentação e metadados de tipos estáticos (propostas Draft PSR-5 e PSR-19).
- **PSR (*PHP Standard Recommendation*):** especificação formal publicada pelo PHP-FIG; uma vez aceita, é imutável em sua semântica.
- **Request Handler:** unidade final (PSR-15) que recebe uma `ServerRequestInterface` e obrigatoriamente produz uma `ResponseInterface`.
- **RFC 2119:** documento da IETF que define o significado normativo de `MUST`, `MUST NOT`, `SHOULD`, `SHOULD NOT` e `MAY` em especificações técnicas.
- **Stoppable Event:** evento que implementa `Psr\EventDispatcher\StoppableEventInterface` (PSR-14), permitindo que um listener interrompa a propagação para listeners subsequentes.
- **Stream:** abstração de fluxo de bytes (`Psr\Http\Message\StreamInterface`, PSR-7) usada para corpos HTTP grandes sem carregar tudo necessariamente em memória de uma só vez.
- **Strict Types:** diretiva `declare(strict_types=1);` que desativa coerções implícitas de tipos escalares nas chamadas de função/método feitas dentro daquele arquivo.
- **TTL (*Time To Live*):** tempo de vida de um item em cache antes de expirar, expresso em segundos (`int`) ou `\DateInterval` (PSR-6 e PSR-16).
