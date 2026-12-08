# PSR-8: Huggable Interface

> **Status: Abandoned** — Proposta oficialmente marcada como **Abandoned** no índice do PHP-FIG. **Não existe pacote oficial `psr/hug` aprovado nem uso em produção.** Este documento preserva o registro histórico e didático da especificação proposta.

## 1. Identificação e Nome Oficial

- **Número:** PSR-8
- **Nome Oficial:** Huggable Interface (*Mutually Assured Hug*)

## 2. Status Atual

**Abandoned** (editor histórico: Larry Garfield).

## 3. Data de Publicação

- **Proposta histórica:** 2014–2015 (nunca aprovada; arquivada como *Abandoned*).

## 4. Link para a Especificação Oficial

- Proposta Arquivada (GitHub `php-fig/fig-standards`): [https://github.com/php-fig/fig-standards/blob/master/proposed/psr-8-hug/](https://github.com/php-fig/fig-standards/blob/master/proposed/psr-8-hug/)
- Índice PHP-FIG: [https://www.php-fig.org/psr/](https://www.php-fig.org/psr/)

## 5. Qual Problema Resolve

Conceitualmente, a proposta foi escrita com tom bem-humorado para estabelecer "uma forma comum para objetos expressarem apoio e apreço mútuo abraçando uns aos outros" — mas teve papel real na comunidade como teste de governança e como exercício de design de interfaces (incluindo o problema clássico de recursão infinita em callbacks mútuos).

## 6. Por que Esse Padrão Foi Criado

Surgiu em um momento de debates acalorados na lista de discussão do PHP-FIG, tanto como uma pausa bem-humorada quanto para exercitar formalmente o fluxo de elaboração de PSRs, regras RFC 2119 e contratos de reciprocidade entre objetos.

## 7. Conceitos Fundamentais

Segundo o texto proposto arquivado:

1. Um objeto `Huggable` abraça outro invocando `hug($this)`.
2. O objeto abraçado DEVERIA abraçar o chamador de volta pelo menos uma vez — o que exige uma condição de parada (ex.: contador de abraços ou rastreamento de estado) para evitar **recursão infinita (`Stack Overflow`)**!
3. A extensão proposta `GroupHuggable` permitiria abraçar uma lista (`iterable`/`array`) de objetos `Huggable`.

## 8. Interfaces e Contratos Envolvidos

**Nenhuma interface oficial aprovada.** A proposta abandonada discutia duas interfaces hipotéticas em um namespace não publicado:

- `\Psr\Hug\Huggable` (`hug(Huggable $h)`)
- `\Psr\Hug\GroupHuggable` (`groupHug($huggables)`)

*(Conforme as regras deste repositório, não declaramos interfaces fictícias sob o namespace reservado `Psr\*`.)*

## 9. Explicação Detalhada dos Métodos

Na proposta histórica (não normativa):

- `hug(Huggable $h)`: expressaria afeto mútuo ao objeto `$h`, exigindo que o receptor retribuísse o abraço com condição de término segura.
- `groupHug($huggables)`: estenderia `Huggable` para abraçar múltiplos objetos.

## 10. Exemplos Práticos

Por se tratar de uma PSR **Abandoned** sem pacote oficial, não criamos implementações em `Psr\Hug\*`. O principal aprendizado arquitetural da PSR-8 para engenheiros PHP é o cuidado com **protocolos de chamada mútua / reentrância** (sempre definir invariante de término para evitar loops infinitos entre objetos colaboradores).

## 11. Casos de Uso Reais

- Nenhum em produção. Serve exclusivamente como referência histórica do ecossistema PHP-FIG e material de estudo sobre governança de padrões e prevenção de recursão infinita.

## 12. Boas Práticas

- Ao projetar protocolos onde dois objetos notificam um ao outro (ex.: sincronização bidirecional ou Observer mútuo), defina sempre uma condição explícita de parada ou idempotência.

## 13. Erros Comuns

- Acreditar que a PSR-8 é uma PSR aceita ou tentar instalar um pacote oficial `psr/hug` inexistente.
- Confundir números de PSRs e pular a PSR-8 sem entender por que a numeração vai de PSR-7 a PSR-11 nas PSRs aceitas.

## 14. Quando Utilizar

- Nunca em aplicações reais.

## 15. Quando Não Utilizar

- Em qualquer código de produção.

## 16. Relação com Outras PSRs

- Explica, junto às abandonadas [PSR-9](../psr-9-security-advisories/README.md) e [PSR-10](../psr-10-security-reporting-process/README.md), o salto na numeração entre as PSRs aceitas **PSR-7** e **PSR-11**.

## 17. Bibliotecas e Implementações Conhecidas

- Não há implementações oficiais recomendadas (apenas repositórios humorísticos históricos na comunidade).

## 18. Como Executar os Exemplos

Esta PSR é **Abandoned** e documental; não possui código executável.

## 19. Como Executar os Testes

Não se aplica (sem contrato executável oficial).
