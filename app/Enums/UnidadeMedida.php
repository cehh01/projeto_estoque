<?php

namespace App\Enums;

use App\Enums\Traits\OpcoesSelect;

enum UnidadeMedida: int
{
    use OpcoesSelect;

    case Unidade = 1;
    case Quilo = 2;
    case Litro = 3;
    case Caixa = 4;

    public function label(): string
    {
        return match ($this) {
            self::Unidade => 'Unidade',
            self::Quilo => 'Quilo',
            self::Litro => 'Litro',
            self::Caixa => 'Caixa',
        };
    }

    public function sigla(): string
    {
        return match ($this) {
            self::Unidade => 'un',
            self::Quilo => 'kg',
            self::Litro => 'L',
            self::Caixa => 'cx',
        };
    }
}
