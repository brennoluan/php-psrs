<?php

declare(strict_types=1);

namespace Psr2\Examples;

/**
 * Referência comparativa das regras herdadas da PSR-2 que permanecem válidas na PSR-12.
 *
 * Atenção: a PSR-2 está DEPRECATED desde 2019-08-10; adote PSR-12 (ou PER Coding Style).
 */
final class StyleEvolutionComparison
{
    public const string STATUS = 'DEPRECATED';
    public const string SUPERSEDED_BY = 'PSR-12';

    /**
     * @return array<string, string>
     */
    public static function keyDifferencesToPsr12(): array
    {
        return [
            'declare_strict_types' => 'PSR-2 não definia formatação de declare(strict_types=1); PSR-12 padroniza o bloco de cabeçalho.',
            'return_types' => 'PSR-2 precedeu PHP 7; PSR-12 padroniza retorno tipado (: Tipo) e nullable (?Tipo).',
            'constant_visibility' => 'PSR-2 não cobria visibilidade de constantes; PSR-12 exige visibilidade explícita.',
            'short_closures_and_traits' => 'PSR-12 detalha uso de traits (use, insteadof, as) e classes anônimas.',
            'import_grouping' => 'PSR-12 padroniza blocos separados para use class, use function e use const.',
        ];
    }
}
