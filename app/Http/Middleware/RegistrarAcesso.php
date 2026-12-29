<?php

namespace App\Http\Middleware;

use App\Enums\Tela;
use App\Models\RegistroAcesso;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RegistrarAcesso
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $tela = Tela::tryFrom((string) $request->route()?->getName());

        if ($tela === null || ! Auth::check() || ! $response->isSuccessful()) {
            return;
        }

        $registro = new RegistroAcesso;
        $registro->usuario()->associate(Auth::user());
        $registro->rota = $tela;
        $registro->save();
    }
}
