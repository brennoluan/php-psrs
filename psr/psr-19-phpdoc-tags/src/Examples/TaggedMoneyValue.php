<?php

declare(strict_types=1);

namespace Psr19\Examples;

use InvalidArgumentException;

/**
 * Representa um valor monetário em centavos com tags documentadas conforme a proposta PSR-19 (Draft).
 *
 * @api
 * @since 1.0.0
 */
final readonly class TaggedMoneyValue
{
    /**
     * @param int $amountInCents Valor em centavos (ex.: 1990 representa 19,90).
     * @param non-empty-string $currency Código ISO 4217 (ex.: BRL, USD, EUR).
     *
     * @throws InvalidArgumentException Quando o código de moeda não tiver exatamente 3 letras.
     */
    public function __construct(
        public int $amountInCents,
        public string $currency,
    ) {
        if (strlen($currency) !== 3) {
            throw new InvalidArgumentException('Currency must be a 3-letter ISO 4217 code.');
        }
    }

    /**
     * Formata o valor monetário para exibição legível.
     *
     * @see self::fromDecimal()
     */
    public function format(): string
    {
        return sprintf('%s %.2f', strtoupper($this->currency), $this->amountInCents / 100);
    }

    /**
     * Cria uma instância a partir de um valor decimal.
     *
     * @param float $amount Valor decimal.
     * @param non-empty-string $currency Código ISO 4217.
     *
     * @return self
     */
    public static function fromDecimal(float $amount, string $currency): self
    {
        return new self((int) round($amount * 100), $currency);
    }

    /**
     * Retorna apenas o inteiro interno para depuração de infraestrutura.
     *
     * @internal Não faz parte da API pública garantida por SemVer.
     */
    public function rawCents(): int
    {
        return $this->amountInCents;
    }

    /**
     * @deprecated 1.1.0 Utilize self::format() no lugar deste método.
     */
    public function toLegacyString(): string
    {
        return $this->format();
    }
}
