# PSR-10: Security Reporting Process

> **Status: Abandoned** — Proposta oficialmente marcada como **Abandoned** no índice do PHP-FIG. Na indústria atual, o problema é resolvido por **`SECURITY.md`**, **RFC 9116 (`/.well-known/security.txt`)** e **GitHub Private Vulnerability Reporting**.

## 1. Identificação e Nome Oficial

- **Número:** PSR-10
- **Nome Oficial:** Security Reporting Process

## 2. Status Atual

**Abandoned** (editor histórico: Michael Hess).

## 3. Data de Publicação

- **Nunca aprovada** (proposta iniciada em 2015 e posteriormente abandonada).

## 4. Link para a Especificação Oficial

- Proposta Arquivada (GitHub `php-fig/fig-standards`): [https://github.com/php-fig/fig-standards/blob/master/proposed/security-reporting-process.md](https://github.com/php-fig/fig-standards/blob/master/proposed/security-reporting-process.md)
- Índice PHP-FIG: [https://www.php-fig.org/psr/](https://www.php-fig.org/psr/)

## 5. Qual Problema Resolve

Buscava padronizar o processo e a descoberta de canais seguros para que pesquisadores de segurança reportassem vulnerabilidades de forma responsável (*Responsible / Coordinated Vulnerability Disclosure*) aos mantenedores de projetos PHP antes da divulgação pública.

## 6. Por que Esse Padrão Foi Criado

Muitos projetos open-source não documentavam claramente como reportar falhas críticas sem abrir uma *issue* pública expondo todos os usuários. A PSR-10 pretendia definir um mecanismo uniforme de descoberta do canal de reporte e prazos de coordenação.

## 7. Conceitos Fundamentais

A proposta abordava:

1. **Descoberta do processo de reporte** (contato de segurança, chave PGP, política de divulgação coordenada).
2. **Fluxo entre pesquisador, mantenedor do projeto e projetos upstream.**
3. **Confidencialidade até a liberação da correção** (conectando-se à publicação do aviso na PSR-9).

## 8. Interfaces e Contratos Envolvidos

**Nenhuma interface PHP nem pacote `psr/*`.** Era uma proposta de processo e convenção documental.

## 9. Explicação Detalhada dos Métodos

Não aplicável (proposta sem contratos de código PHP).

## 10. Exemplos Práticos

Os equivalentes modernos adotados globalmente em substituição à proposta PSR-10 são:

1. **`SECURITY.md`** na raiz do repositório Git (versões suportadas e instruções de reporte privado).
2. **GitHub Private Vulnerability Reporting** (aba *Security → Advisories → Report a vulnerability*).
3. **RFC 9116 (`/.well-known/security.txt`)** em domínios web:

```text
Contact: mailto:security@example.org
Expires: 2027-12-31T23:59:59.000Z
Preferred-Languages: pt-BR, en
Policy: https://example.org/security-policy
```

## 11. Casos de Uso Reais

- Políticas de divulgação responsável em bibliotecas Composer, frameworks e APIs corporativas.

## 12. Boas Práticas

- Mantenha um arquivo `SECURITY.md` atualizado e ative o reporte privado de vulnerabilidades no GitHub.
- Em aplicações web públicas, publique `/.well-known/security.txt` conforme a RFC 9116.

## 13. Erros Comuns

- Reportar vulnerabilidades de segurança em *issues* ou *pull requests* públicas.
- Não definir um canal privado claro de contato de segurança em projetos open-source relevantes.

## 14. Quando Utilizar

- Não utilize a PSR-10 (abandonada). Adote **`SECURITY.md`**, **Private Vulnerability Reporting** e **RFC 9116 (`security.txt`)**.

## 15. Quando Não Utilizar

- Em qualquer projeto atual (especificação abandonada).

## 16. Relação com Outras PSRs

- Complementava a também abandonada **[PSR-9 (Security Advisories)](../psr-9-security-advisories/README.md)**.

## 17. Bibliotecas e Implementações Conhecidas

- **RFC 9116 (`security.txt`)** — padrão IETF universal para descoberta de contatos de segurança.
- **GitHub Security Policy (`SECURITY.md`)** e **Private Vulnerability Reporting**.

## 18. Como Executar os Exemplos

Esta PSR é **Abandoned** e documental; não possui código executável.

## 19. Como Executar os Testes

Não se aplica (PSR abandonada sem contratos PHP).
