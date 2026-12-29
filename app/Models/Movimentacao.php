<?php

namespace App\Models;

use App\Enums\TipoMovimentacao;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

#[Table('movimentacoes')]
#[Fillable(['tipo', 'quantidade', 'observacao'])]
class Movimentacao extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'tipo' => TipoMovimentacao::class,
            'quantidade' => 'decimal:3',
            'saldo_anterior' => 'decimal:3',
            'saldo_posterior' => 'decimal:3',
        ];
    }

    #[Scope]
    protected function doUsuario(Builder $query): void
    {
        $query->where('user_id', Auth::id());
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }
}
