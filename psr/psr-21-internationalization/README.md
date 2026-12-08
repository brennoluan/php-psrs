# PSR-21: Internationalization

> **Status: Draft** — Proposta em estágio inicial de rascunho (*Draft*) no PHP-FIG, cuja seção de especificação ainda consta como **`TBD`** no repositório oficial. **Não existem interfaces oficiais aprovadas nem pacote `psr/*` publicado.**

## 1. Identificação e Nome Oficial

- **Número:** PSR-21
- **Nome Oficial:** Internationalization (*Common Interfaces and Functionality for Interoperability of Message Translation and Formatting*)

## 2. Status Atual

**Draft** (editor: Navarr Barnier; sponsor: Larry Garfield).

## 3. Data de Publicação

- **Não publicada** (proposta em estágio *Draft* com especificação pendente — `TBD`).

## 4. Link para a Especificação Oficial

- Proposta Oficial (GitHub `php-fig/fig-standards`): [https://github.com/php-fig/fig-standards/blob/master/proposed/internationalization.md](https://github.com/php-fig/fig-standards/blob/master/proposed/internationalization.md)
- Índice PHP-FIG: [https://www.php-fig.org/psr/](https://www.php-fig.org/psr/)

## 5. Qual Problema Resolve

Visa criar interfaces comuns para **tradução e formatação de mensagens internacionalizadas (i18n)**, incluindo pluralização, gênero, formatação de números, moedas e datas de acordo com o *locale*, permitindo que bibliotecas PHP emitam mensagens traduzíveis independentemente do framework hospedeiro.

## 6. Por que Esse Padrão Foi Criado

Bibliotecas de validação, autenticação e domínio precisam emitir mensagens legíveis para o usuário final em múltiplos idiomas, mas hoje cada framework (Symfony Translation, Laravel Translator, Laminas I18n, Gettext) expõe contratos diferentes.

## 7. Conceitos Fundamentais

Segundo o escopo inicial da proposta PSR-21:

1. **Separação entre catálogo de tradução e formatação de mensagens** (frequentemente inspirada no padrão **ICU MessageFormat**).
2. **Suporte a locales (BCP 47)**, pluralização complexa por idioma e interpolação segura de parâmetros.
3. **Interoperabilidade para bibliotecas:** permitir que pacotes independentes aceitem um tradutor padrão da aplicação sem acoplar-se a um framework.

## 8. Interfaces e Contratos Envolvidos

**Ainda não definidos oficialmente.** O documento oficial em `php-fig/fig-standards/proposed/internationalization.md` encontra-se em estágio `1. Specification — TBD`. Por precisão técnica, **não inventamos interfaces nem namespaces `Psr\*` inexistentes**.

## 9. Explicação Detalhada dos Métodos

Não aplicável enquanto a especificação oficial estiver em estado `TBD`.

## 10. Exemplos Práticos

Enquanto a PSR-21 não é finalizada, a recomendação prática no PHP 8.5 é utilizar a extensão nativa `ext-intl` (`MessageFormatter` / `NumberFormatter`) ou contratos consolidados como `symfony/translation-contracts`:

```php
// Exemplo conceitual com a extensão nativa PHP intl (ICU MessageFormat):
// $formatter = new \MessageFormatter('pt_BR', '{count, plural, =0{Nenhum item} one{1 item} other{# itens}}');
// echo $formatter->format(['count' => 3]); // "3 itens"
```

## 11. Casos de Uso Reais

- Aplicações SaaS multi-idioma e multi-moeda.
- Bibliotecas de validação que precisam retornar erros localizados no idioma do usuário.

## 12. Boas Práticas

- Armazene códigos de idioma no padrão **BCP 47** (`pt-BR`, `en-US`, `es-AR`).
- Nunca implemente pluralização com `if ($count === 1)` — vários idiomas possuem 3 a 6 formas plurais (use **ICU MessageFormat**).
- Encapsule a biblioteca de tradução atrás de uma interface própria da sua aplicação enquanto a PSR-21 não se torna *Accepted*.

## 13. Erros Comuns

- Assumir que já existe um pacote oficial `psr/i18n` ou `psr/translation` estável.
- Concatenar fragmentos de frases traduzidas separadamente (quebra a gramática em outros idiomas).

## 14. Quando Utilizar

- Acompanhe a evolução da proposta no PHP-FIG; **não adote em produção** antes da aprovação final (*Accepted*).

## 15. Quando Não Utilizar

- Em projetos de produção atuais — utilize soluções consolidadas (`ext-intl`, `symfony/translation`, `laminas/laminas-i18n`) atrás de uma abstração própria.

## 16. Relação com Outras PSRs

- Futuramente poderá integrar-se com **[PSR-11](../psr-11-container-interface/README.md)** (injeção do tradutor) e **[PSR-15](../psr-15-http-handlers/README.md)** (negociação de `Accept-Language` via middleware).

## 17. Bibliotecas e Implementações Conhecidas

Alternativas estáveis atuais enquanto a PSR-21 permanece em *Draft*:

- **PHP `ext-intl`** (`MessageFormatter`, `NumberFormatter`, `IntlDateFormatter`)
- **Symfony Translation** (`symfony/translation` e `symfony/translation-contracts`)
- **Laminas I18n** (`laminas/laminas-i18n`)

## 18. Como Executar os Exemplos

Esta PSR está em estado **Draft (`TBD`)** e não possui contratos executáveis oficiais.

## 19. Como Executar os Testes

Não se aplica (especificação ainda em elaboração).
