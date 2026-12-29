<?php

namespace App\Models;

use App\Enums\TipoMovimentacao;
use App\Enums\UnidadeMedida;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

#[Fillable(['categoria_id', 'codigo', 'nome', 'unidade', 'estoque_minimo', 'ativo'])]
class Produto extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'unidade' => UnidadeMedida::class,
            'saldo_atual' => 'decimal:3',
            'estoque_minimo' => 'decimal:3',
            'ativo' => 'boolean',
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

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function movimentacoes(): HasMany
    {
        return $this->hasMany(Movimentacao::class);
    }

    public function movimentar(array $dados): Movimentacao
    {
        return DB::transaction(function () use ($dados) {
            $produto = static::query()->lockForUpdate()->findOrFail($this->id);

            $movimentacao = new Movimentacao($dados);
            $saida = $movimentacao->tipo === TipoMovimentacao::Saida;

            if ($saida && bccomp($movimentacao->quantidade, $produto->saldo_atual, 3) > 0) {
                throw ValidationException::withMessages(['quantidade' => 'Quantidade de saída indisponível no estoque!']);
            }

            $movimentacao->usuario()->associate($produto->user_id);
            $movimentacao->produto()->associate($produto->id);
            $movimentacao->saldo_anterior = $produto->saldo_atual;
            $movimentacao->saldo_posterior = $saida
                ? bcsub($produto->saldo_atual, $movimentacao->quantidade, 3)
                : bcadd($produto->saldo_atual, $movimentacao->quantidade, 3);
            $movimentacao->save();

            $produto->saldo_atual = $movimentacao->saldo_posterior;
            $produto->save();

            return $movimentacao;
        });
    }
}
