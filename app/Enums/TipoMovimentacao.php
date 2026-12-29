<?php

namespace App\Enums;

use App\Enums\Traits\OpcoesSelect;

enum TipoMovimentacao: int
{
    use OpcoesSelect;

    case Entrada = 1;
    case Saida = 2;

    public function label(): string
    {
        return match ($this) {
            self::Entrada => 'Entrada',
            self::Saida => 'Saída',
        };
    }
}
