# PSR-9: Security Advisories

> **Status: Abandoned** — Proposta oficialmente marcada como **Abandoned** no índice do PHP-FIG. O problema foi posteriormente resolvido na prática pelo ecossistema com **Composer Audit**, **GitHub Security Advisories**, **FriendsOfPHP/security-advisories** e o formato **OSV / CVE**.

## 1. Identificação e Nome Oficial

- **Número:** PSR-9
- **Nome Oficial:** Security Advisories

## 2. Status Atual

**Abandoned** (editor histórico: Michael Hess).

## 3. Data de Publicação

- **Nunca aprovada** (proposta iniciada em 2015 e posteriormente abandonada).

## 4. Link para a Especificação Oficial

- Proposta Arquivada (GitHub `php-fig/fig-standards`): [https://github.com/php-fig/fig-standards/blob/master/proposed/security-disclosure-publication.md](https://github.com/php-fig/fig-standards/blob/master/proposed/security-disclosure-publication.md)
- Índice PHP-FIG: [https://www.php-fig.org/psr/](https://www.php-fig.org/psr/)

> **Nota histórica verificada no repositório oficial:** os textos arquivados de `security-disclosure-publication.md` e `security-reporting-process.md` tiveram os números PSR-9 e PSR-10 invertidos na introdução durante a redação original. No índice oficial em `php-fig.org/psr/`, **PSR-9** corresponde a **Security Advisories** (divulgação estruturada de vulnerabilidades) e **PSR-10** a **Security Reporting Process**.

## 5. Qual Problema Resolve

Buscava padronizar um formato estruturado e descoberta automatizada para **avisos públicos de segurança (Security Advisories)** em projetos PHP, permitindo que ferramentas automatizadas alertassem desenvolvedores sobre dependências vulneráveis.

## 6. Por que Esse Padrão Foi Criado

Na época da proposta, cada projeto PHP publicava alertas de segurança em blogs, listas de e-mail ou fóruns em formatos livres, dificultando a detecção automática de CVEs nas dependências de um projeto.

## 7. Conceitos Fundamentais

A proposta discutia:

1. Descoberta padronizada de avisos de segurança publicados por mantenedores de pacotes.
2. Formato estruturado contendo pacotes afetados, versões vulneráveis, versões corrigidas, severidade e referências CVE.

## 8. Interfaces e Contratos Envolvidos

**Nenhuma interface PHP nem pacote `psr/*`.** Tratava-se de uma proposta de formato de metadados e protocolo de divulgação.

## 9. Explicação Detalhada dos Métodos

Não aplicável (proposta sem contratos de código PHP).

## 10. Exemplos Práticos

Como a PSR-9 foi abandonada, a solução moderna equivalente no ecossistema PHP 8.5 / Composer 2 é nativa via `composer audit`:

```bash
# Verifica todas as dependências instaladas contra Packagist / GitHub Advisory Database / FriendsOfPHP
composer audit
```

E, para publicação de avisos por mantenedores open-source:

- **GitHub Security Advisories (GHSA)** no formato padronizado **OSV (Open Source Vulnerability)**, consumido automaticamente pelo Packagist e pelo `composer audit`.

## 11. Casos de Uso Reais

- Auditoria automatizada de vulnerabilidades em pipelines CI/CD (`composer audit --locked`).
- Bloqueio preventivo de pacotes vulneráveis no `composer.json` com `roave/security-advisories`.

## 12. Boas Práticas

- Execute `composer audit` regularmente no CI e em atualizações de dependências.
- Publique vulnerabilidades de bibliotecas PHP via **GitHub Security Advisories** para propagação imediata ao Packagist.

## 13. Erros Comuns

- Tentar implementar formatos legados da proposta abandonada PSR-9 em vez de usar os padrões modernos (OSV/GHSA/Packagist Advisories).

## 14. Quando Utilizar

- Não utilize a PSR-9 (abandonada). Utilize **`composer audit`** e **GHSA / OSV**.

## 15. Quando Não Utilizar

- Em qualquer projeto atual (especificação abandonada).

## 16. Relação com Outras PSRs

- Complementava a também abandonada **[PSR-10 (Security Reporting Process)](../psr-10-security-reporting-process/README.md)**.

## 17. Bibliotecas e Implementações Conhecidas

- **Composer Audit** (nativo no Composer 2.4+)
- **Packagist Security Advisories API**
- **FriendsOfPHP Security Advisories** (`FriendsOfPHP/security-advisories`)
- **Roave Security Advisories** (`roave/security-advisories`)

## 18. Como Executar os Exemplos

Você pode testar a auditoria moderna de segurança diretamente neste repositório com:

```bash
composer audit
```

## 19. Como Executar os Testes

Não se aplica (PSR abandonada sem contratos PHP).
