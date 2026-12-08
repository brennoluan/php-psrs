# PSR-20: Clock

## 1. Identificação e Nome Oficial

- **Número:** PSR-20
- **Nome Oficial:** Clock

## 2. Status Atual

**Accepted**

## 3. Data de Publicação

- **Aprovação oficial:** Novembro/Dezembro de 2022 (`psr/clock` v1.0.0 publicada em 2022-11-25)

## 4. Link para a Especificação Oficial

- Especificação: [https://www.php-fig.org/psr/psr-20/](https://www.php-fig.org/psr/psr-20/)
- Meta Document: [https://www.php-fig.org/psr/psr-20/meta/](https://www.php-fig.org/psr/psr-20/meta/)
- Pacote Oficial: [`psr/clock`](https://packagist.org/packages/psr/clock) (`^1.0`)

## 5. Qual Problema Resolve

Remove o acoplamento direto ao relógio global do sistema (`new DateTimeImmutable()`, `time()`, `date()`), que torna regras sensíveis ao tempo (expiração de tokens, TTL de cache, faturamento, janelas de *rate limit*) difíceis de testar de forma determinística e rápida.

## 6. Por que Esse Padrão Foi Criado

Várias bibliotecas PHP (como `lcobucci/clock`, `symfony/clock`, `stella-maris/clock`) criaram interfaces quase idênticas para abstrair o relógio do sistema. A PSR-20 unificou esse contrato em uma interface minimalista de um único método, permitindo interoperabilidade imediata entre qualquer biblioteca e framework.

## 7. Conceitos Fundamentais

1. **Imutabilidade:** o retorno é obrigatoriamente `\DateTimeImmutable`, impedindo mutação acidental do instante obtido.
2. **Sem suposição de timezone fixa:** chamadores não devem presumir o timezone retornado pela implementação; devem converter explicitamente (`->setTimezone(...)`) quando o fuso importar.
3. **Sem exceção declarada:** `now()` representa o instante atual segundo a estratégia injetada (relógio real em produção, relógio congelado/avançável em testes).

## 8. Interfaces e Contratos Envolvidos

Fornecido pelo pacote oficial **`psr/clock:^1.0`**:

- `Psr\Clock\ClockInterface`

## 9. Explicação Detalhada dos Métodos

Em `Psr\Clock\ClockInterface`:

- `now(): \DateTimeImmutable` — retorna o instante atual como um objeto `DateTimeImmutable`.

## 10. Exemplos Práticos

- **Implementações didáticas:** [`SystemClock`](src/Implementations/SystemClock.php) e [`FrozenClock`](src/Implementations/FrozenClock.php).
- **Básico:** [`examples/basic/system_vs_frozen_clock.php`](examples/basic/system_vs_frozen_clock.php) — compara `SystemClock` com `FrozenClock`.
- **Intermediário:** [`examples/intermediate/token_expiration_service.php`](examples/intermediate/token_expiration_service.php) — [`AccessTokenService`](src/Examples/AccessTokenService.php) testando expiração de token sem `sleep()`.
- **Avançado:** [`examples/advanced/subscription_billing_clock.php`](examples/advanced/subscription_billing_clock.php) — [`SubscriptionRenewalPolicy`](src/Examples/SubscriptionRenewalPolicy.php) controlando período de carência e suspensão de assinaturas.

## 11. Casos de Uso Reais

- Validação de JWT (`exp`, `nbf`, `iat`) e códigos OTP/2FA.
- Cálculo de expiração (TTL) em pools de cache PSR-6 e PSR-16.
- Regras financeiras, cupons promocionais com data de validade e *rate limiting* por janela deslizante.

## 12. Boas Práticas

- Injete `ClockInterface` no construtor de toda classe que tome decisões baseadas no tempo atual.
- Utilize UTC no `SystemClock` em produção e converta para o fuso do usuário apenas na camada de apresentação.
- Em testes, use um `FrozenClock` com datas explícitas (incluindo testes de fronteira: 1 segundo antes e no exato segundo da expiração).

## 13. Erros Comuns

- Chamar `new DateTimeImmutable()` diretamente dentro do domínio e recorrer a `sleep()` nos testes.
- Assumir que o `ClockInterface` sempre retorna o fuso local do servidor.
- Armazenar o resultado de `$clock->now()` em uma propriedade de serviço singleton de longa duração (em vez de chamar `$this->clock->now()` em cada operação).

## 14. Quando Utilizar

- Sempre que a lógica de negócio depender da data/hora atual e precisar de testes reproduzíveis e instantâneos.

## 15. Quando Não Utilizar

- Em scripts descartáveis ou pontos de infraestrutura triviais onde o timestamp não influencia lógica de negócio nem precisa ser controlado em testes.

## 16. Relação com Outras PSRs

- **[PSR-6](../psr-6-caching-interface/README.md) e [PSR-16](../psr-16-simple-cache/README.md):** permite testar expiração de cache (TTL) deterministicamente sem esperar segundos reais.
- **[PSR-11](../psr-11-container-interface/README.md):** `ClockInterface::class` é facilmente registrada como serviço único no container.

## 17. Bibliotecas e Implementações Conhecidas

- `symfony/clock` (`NativeClock`, `MockClock`, `MonotonicClock`).
- `lcobucci/clock` (`SystemClock`, `FrozenClock`).
- `carbonphp/carbon` (compatível via `CarbonImmutable` / adaptadores PSR-20).

## 18. Como Executar os Exemplos

```bash
composer run psr-20:basic
composer run psr-20:intermediate
composer run psr-20:advanced
```

## 19. Como Executar os Testes

```bash
vendor/bin/phpunit psr/psr-20-clock/tests
```
