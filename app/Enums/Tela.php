<?php

namespace App\Enums;

enum Tela: string
{
    case Dashboard = 'dashboard';
    case Produtos = 'produtos';
    case Movimentacoes = 'movimentacoes';
    case RegistrosAcesso = 'registros_acesso';
    case Feedbacks = 'feedbacks';
    case Perfil = 'profile.edit';

    public function label(): string
    {
        return match ($this) {
            self::Dashboard => 'Dashboard',
            self::Produtos => 'Produtos',
            self::Movimentacoes => 'Movimentações',
            self::RegistrosAcesso => 'Registros de acesso',
            self::Feedbacks => 'Deixe sua sugestão',
            self::Perfil => 'Meu perfil',
        };
    }
}
