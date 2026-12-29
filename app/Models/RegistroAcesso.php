<?php

namespace App\Models;

use App\Enums\Tela;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('registros_acesso')]
class RegistroAcesso extends Model
{
    public const CREATED_AT = 'acessado_em';

    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'rota' => Tela::class,
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
