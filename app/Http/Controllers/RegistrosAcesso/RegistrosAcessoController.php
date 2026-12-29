<?php

namespace App\Http\Controllers\RegistrosAcesso;

use App\Http\Controllers\Controller;
use App\Models\RegistroAcesso;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrosAcessoController extends Controller
{
    public function __construct(
        private RegistroAcesso $registro_acesso,
    ) {}

    public function index(): View
    {
        return view('registros_acesso.index');
    }

    public function table_data(Request $request): JsonResponse
    {
        $linhas = $this->registro_acesso->with('usuario');

        $totalData = $linhas->count();

        if ($request->filled('data_inicio')) {
            $linhas->whereDate('acessado_em', '>=', $request->input('data_inicio'));
        }

        if ($request->filled('data_fim')) {
            $linhas->whereDate('acessado_em', '<=', $request->input('data_fim'));
        }

        $totalFiltered = $linhas->count();

        $direction = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $linhas->orderBy('acessado_em', $direction)->orderBy('id', $direction);

        if ($request->integer('length') !== -1) {
            $linhas->offset(max($request->integer('start'), 0))
                ->limit(min(max($request->integer('length', 10), 1), 100));
        }

        $linhas = $linhas->get();

        $data = [];

        foreach ($linhas as $linha) {
            $data[] = [
                'usuario' => e($linha->usuario->name),
                'tela' => $linha->rota->label(),
                'acessado_em' => $linha->acessado_em->format('d/m/Y H:i'),
            ];
        }

        return response()->json([
            'draw' => $request->integer('draw'),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data' => $data,
        ]);
    }
}
