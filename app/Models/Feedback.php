<?php

namespace App\Models;

use App\Enums\TipoFeedback;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

#[Table('feedbacks')]
#[Fillable(['tipo', 'mensagem'])]
class Feedback extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'tipo' => TipoFeedback::class,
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

    public function criarIssue(): void
    {
        $label = $this->tipo->labelIssue();

        if ($label === null || ! config('services.github.token')) {
            return;
        }

        $mensagem = e(Str::wordWrap($this->mensagem, 100));

        Http::withToken(config('services.github.token'))
            ->accept('application/vnd.github+json')
            ->connectTimeout(3)
            ->timeout(10)
            ->post('https://api.github.com/repos/'.config('services.github.repositorio').'/issues', [
                'title' => "[Enviado por usuário] {$this->tipo->label()}: ".Str::limit(Str::squish($this->mensagem), 60),
                'body' => "> **Mensagem de um usuário do sistema**, enviada pela tela \"Deixe sua sugestão\".\n> A issue foi aberta automaticamente e não foi escrita pelo dono do repositório.\n\n<pre>\n{$mensagem}\n</pre>",
                'labels' => [$label],
            ])
            ->throw();
    }
}
