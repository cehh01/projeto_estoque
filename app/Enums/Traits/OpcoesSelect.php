<?php

namespace App\Enums\Traits;

trait OpcoesSelect
{
    public static function opcoes(): array
    {
        $opcoes = [];

        foreach (self::cases() as $opcao) {
            $opcoes[$opcao->value] = $opcao->label();
        }

        return $opcoes;
    }
}
