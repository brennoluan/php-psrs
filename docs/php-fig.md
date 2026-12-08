# PHP-FIG — PHP Framework Interop Group

O **PHP-FIG (PHP Framework Interop Group)** é o grupo responsável por definir padrões de interoperabilidade para o ecossistema PHP. Fundado originalmente em 2009 como *Framework Interoperability Group* por representantes dos principais projetos PHP da época (como Zend Framework, Symfony, CakePHP, Doctrine, Drupal, Composer, entre outros), o grupo evoluiu para uma organização aberta com governança formal.

Site oficial: [https://www.php-fig.org/](https://www.php-fig.org/)

## Estrutura de Governança

Conforme os *Bylaws* oficiais do PHP-FIG:

- **Member Projects:** projetos PHP relevantes que participam das votações e discussões.
- **Core Committee:** comitê eleito responsável por garantir coerência arquitetural, qualidade técnica e alinhamento com o ecossistema em todas as especificações.
- **Secretaries:** responsáveis pela condução administrativa, votações e organização do grupo.
- **Working Groups (WGs):** grupos temporários formados por um *Editor*, um *Sponsor* (membro do Core Committee) e participantes da comunidade para redigir uma especificação específica.

## Ciclo de Vida de uma PSR

Toda **PHP Standard Recommendation (PSR)** segue um fluxo formal definido no *PSR Workflow Bylaw*:

```text
Pre-Draft ──► Draft (Entrance Vote) ──► Review ──► Accepted ──► [Deprecated]
                  │                        │
                  └──────► Abandoned ◄─────┘
```

| Status | Significado Oficial |
| :--- | :--- |
| **Draft** | A proposta passou pelo *Entrance Vote* do Core Committee e está em elaboração ativa por um Working Group. Sujeita a mudanças profundas; não possui estabilidade garantida. |
| **Review** | A especificação está tecnicamente madura e passa por revisão pública e implementação experimental antes da votação final. |
| **Accepted** | Padrão aprovado em votação oficial. Sua semântica e compatibilidade retroativa tornam-se imutáveis (apenas correções editoriais via *errata* são permitidas). |
| **Deprecated** | Padrão anteriormente aprovado, mas substituído por uma recomendação mais moderna (ex.: PSR-0 substituída por PSR-4; PSR-2 substituída por PSR-12). |
| **Abandoned** | Proposta cujo Working Group encerrou atividades ou foi dissolvido sem aprovação final. Pode ser retomada futuramente via novo *Entrance Vote*. |

## RFC 2119 nas Especificações

As especificações do PHP-FIG adotam a terminologia normativa da **RFC 2119** (e BCP 14 / RFC 8174 nos padrões mais recentes):

- **MUST / REQUIRED / SHALL:** requisito absoluto da especificação.
- **MUST NOT / SHALL NOT:** proibição absoluta.
- **SHOULD / RECOMMENDED:** fortemente recomendado; só pode ser ignorado com justificativa técnica sólida.
- **MAY / OPTIONAL:** verdadeiramente opcional.

## Evolução das Interfaces (`psr/*`) e *Upgrading PSRs*

Quando o PHP passou a suportar *scalar type hints*, *return types*, *union types* e `Stringable` (PHP 7.x e 8.x), o PHP-FIG aprovou a política de **PSR Interface Evolution**: pacotes `psr/*` podem lançar novas versões *major* (`2.0`, `3.0`) adicionando tipagem nativa sem alterar o contrato semântico da PSR original. Por exemplo:

- `psr/log` `1.x` (PHP 5.3+) → `2.0` (return types, PHP 8.0+) → `3.0` (parameter + return types, PHP 8.0+).
- `psr/http-message` `1.x` → `2.0` (parameter + return types).

## PSRs vs. PERs (*PHP Evolving Recommendations*)

Como PSRs são **imutáveis após aprovação**, padrões de estilo de código sofrem a cada nova versão do PHP (atributos, enums, *readonly classes*, *property hooks*, *asymmetric visibility*, operador pipe `|>` no PHP 8.5). Para resolver isso sem criar uma nova PSR a cada ano, o PHP-FIG criou os **PERs (PHP Evolving Recommendations)**:

- Diferente das PSRs, um **PER** utiliza versionamento contínuo (`2.0`, `3.0`, `3.1`).
- O **PER Coding Style (PER-CS)** estende, expande e substitui a **PSR-12** como guia vivo de estilo de código (versão `3.1` lançada em agosto de 2026).
- Mesmo com a existência do PER-CS, a **PSR-12** permanece com status oficial **Accepted** no índice do PHP-FIG e continua amplamente adotada como linha de base por ferramentas de lint e projetos legados e modernos.

Referência oficial: [https://www.php-fig.org/per/](https://www.php-fig.org/per/)
