<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Movimentacao;
use App\Models\Produto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private Produto $produto,
        private Movimentacao $movimentacao,
    ) {}

    public function index(): View
    {
        $produtos = $this->produto->doUsuario()->where('ativo', true);

        $return = [
            'total_produtos' => $produtos->clone()->count(),
            'estoque_baixo' => $produtos->clone()->whereColumn('saldo_atual', '<', 'estoque_minimo')->where('saldo_atual', '>', 0)->count(),
            'sem_estoque' => $produtos->clone()->where('saldo_atual', 0)->count(),
            'movimentacoes_hoje' => $this->movimentacao->doUsuario()->whereToday('created_at')->count(),
        ];

        return view('dashboard.index', $return);
    }

    public function table_data(Request $request): JsonResponse
    {
        $columns = [
            'codigo',
            'nome',
            'saldo_atual',
            'estoque_minimo',
        ];

        $linhas = $this->produto->doUsuario()->where('ativo', true)->where(function ($query) {
            $query->whereColumn('saldo_atual', '<', 'estoque_minimo')
                ->orWhere('saldo_atual', 0);
        });

        $totalData = $linhas->count();

        $column = $columns[$request->integer('order.0.column', 2)] ?? 'saldo_atual';
        $direction = $request->input('order.0.dir') === 'desc' ? 'desc' : 'asc';

        $linhas = $linhas->orderBy($column, $direction)
            ->orderBy('id')
            ->offset(max($request->integer('start'), 0))
            ->limit(min(max($request->integer('length', 10), 1), 100))
            ->get();

        $data = [];

        foreach ($linhas as $linha) {
            $data[] = [
                'codigo' => e($linha->codigo ?? '-'),
                'nome' => e($linha->nome),
                'saldo_atual' => $linha->saldo_atual,
                'estoque_minimo' => $linha->estoque_minimo,
                'unidade' => $linha->unidade->sigla(),
                'situacao' => $linha->saldo_atual > 0
                    ? '<span class="badge bg-warning-subtle text-warning-emphasis">Estoque baixo</span>'
                    : '<span class="badge bg-danger-subtle text-danger">Sem estoque</span>',
            ];
        }

        return response()->json([
            'draw' => $request->integer('draw'),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalData,
            'data' => $data,
        ]);
    }
}
