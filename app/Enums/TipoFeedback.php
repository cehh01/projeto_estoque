<?php

namespace App\Enums;

use App\Enums\Traits\OpcoesSelect;

enum TipoFeedback: int
{
    use OpcoesSelect;

    case Sugestao = 1;
    case Problema = 2;
    case Elogio = 3;
    case Outro = 4;

    public function label(): string
    {
        return match ($this) {
            self::Sugestao => 'Sugestão',
            self::Problema => 'Problema',
            self::Elogio => 'Elogio',
            self::Outro => 'Outro',
        };
    }

    public function cor(): string
    {
        return match ($this) {
            self::Sugestao => 'primary',
            self::Problema => 'danger',
            self::Elogio => 'success',
            self::Outro => 'secondary',
        };
    }

    public function labelIssue(): ?string
    {
        return match ($this) {
            self::Sugestao => 'enhancement',
            self::Problema => 'bug',
            default => null,
        };
    }
}
