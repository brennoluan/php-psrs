# Introdução — PHP Standards (PSR na Prática)

O projeto **PHP Standards — PSR na Prática** é um guia técnico de referência e um laboratório executável dedicado a todas as **PHP Standards Recommendations (PSRs)** publicadas pelo [PHP-FIG (PHP Framework Interop Group)](https://www.php-fig.org/).

## Por que estudar PSRs?

No ecossistema PHP moderno, bibliotecas, SDKs, microserviços e frameworks conversam entre si sem acoplamento rígido graças a contratos padronizados. Em vez de amarrar regras de negócio a um framework específico, você programa contra **interfaces oficiais** (`psr/*`) e convenções compartilhadas:

- **Interoperabilidade real:** troque o motor de logs (de um `FileLogger` para o `Monolog`), o cliente HTTP ou o container de injeção de dependências sem reescrever o domínio da aplicação.
- **Redução de atrito cognitivo:** estilo de código uniforme (PSR-1, PSR-12 e PER Coding Style) e autoload previsível (PSR-4) tornam qualquer base de código familiar desde o primeiro arquivo.
- **Testabilidade:** abstrações como `Psr\Clock\ClockInterface` (PSR-20) e `Psr\Http\Client\ClientInterface` (PSR-18) eliminam dependências globais e efeitos colaterais nos testes automatizados.
- **Arquitetura limpa (SOLID / Clean Architecture):** as PSRs materializam o Princípio da Inversão de Dependência (DIP) e a Segregação de Interfaces (ISP) no dia a dia do PHP.

## Como este repositório está organizado

```text
php-standards/
├── docs/          # Fundamentos do PHP-FIG, matriz de status, compatibilidade e glossário
├── psr/           # Documentação e implementações individuais para cada PSR (PSR-0 a PSR-22)
├── examples/      # Integrações entre múltiplas PSRs e uma API REST real sem frameworks
├── tests/         # Testes de integração e ponta a ponta
└── bin/           # Utilitários de validação dos subpacotes Composer
```

### Separação didática adotada em cada PSR

Em todas as PSRs que possuem contratos oficiais, mantemos uma separação explícita entre quatro camadas:

1. **Especificação oficial:** o documento normativo publicado em `php-fig.org/psr/` (regras RFC 2119: `MUST`, `SHOULD`, `MAY`).
2. **Pacote oficial de interfaces (`psr/*`):** distribuído pelo PHP-FIG no Packagist (ex.: `psr/log`, `psr/http-message`). Nunca reimplementamos esses contratos manualmente.
3. **Implementação concreta:** classes didáticas próprias em `src/Implementations/` (e, quando didaticamente relevante, bibliotecas de mercado como `monolog/monolog` e `nyholm/psr7`).
4. **Exemplos progressivos (`examples/`):** cenários reais em três níveis — **Básico**, **Intermediário** e **Avançado** — acompanhados de testes automatizados em `tests/`.

## Pré-requisitos

- **PHP 8.5+**
- **Composer 2+**

Todos os arquivos PHP do repositório utilizam `declare(strict_types=1);`, tipagem explícita completa, estilo **PSR-12** validado por PHP-CS-Fixer, análise estática **PHPStan nível 9** e testes automatizados em **PHPUnit 13**.

## Próximos passos

1. Leia [O que é o PHP-FIG](php-fig.md) para entender governança e ciclo de vida das PSRs (e dos PERs).
2. Consulte o [Panorama Completo das PSRs](psr-overview.md) com os 23 padrões oficiais (PSR-0 a PSR-22).
3. Verifique a [Matriz de Compatibilidade](compatibility.md) entre versões PHP e pacotes `psr/*`.
4. Explore o [Glossário Técnico](glossary.md) para termos recorrentes nas especificações.
