<?php

namespace App\Http\Controllers\Movimentacoes;

use App\Enums\TipoMovimentacao;
use App\Http\Controllers\Controller;
use App\Models\Movimentacao;
use App\Models\Produto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MovimentacoesController extends Controller
{
    public function __construct(
        private Movimentacao $movimentacao,
        private Produto $produto,
    ) {}

    public function index(): View
    {
        $return = [
            'tipos' => TipoMovimentacao::opcoes(),
            'produtos' => $this->produto->doUsuario()->orderBy('nome')->pluck('nome', 'id'),
        ];

        return view('movimentacoes.index', $return);
    }

    public function table_data(Request $request): JsonResponse
    {
        $columns = [
            'created_at',
            'produto_id',
            'tipo',
            'quantidade',
            'saldo_anterior',
            'saldo_posterior',
            'observacao',
        ];

        $linhas = $this->movimentacao->doUsuario()->with('produto');

        $totalData = $linhas->count();

        if ($request->filled('search.value')) {
            $search = $request->input('search.value');

            $linhas->where(function ($query) use ($search) {
                $query->where('observacao', 'like', "%{$search}%")
                    ->orWhereRelation('produto', 'nome', 'like', "%{$search}%");
            });
        }

        if ($request->filled('data_inicio')) {
            $linhas->whereDate('created_at', '>=', $request->input('data_inicio'));
        }

        if ($request->filled('data_fim')) {
            $linhas->whereDate('created_at', '<=', $request->input('data_fim'));
        }

        if ($request->filled('tipo')) {
            $linhas->where('tipo', $request->input('tipo'));
        }

        if ($request->filled('produto')) {
            $linhas->where('produto_id', $request->input('produto'));
        }

        $totalFiltered = $linhas->count();

        $column = $columns[$request->integer('order.0.column')] ?? 'created_at';
        $direction = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $linhas = $linhas->orderBy($column, $direction)
            ->orderBy('id', $direction)
            ->offset(max($request->integer('start'), 0))
            ->limit(min(max($request->integer('length', 10), 1), 100))
            ->get();

        $data = [];

        foreach ($linhas as $linha) {
            $show = "<button type='button' title='Visualizar' data-id='{$linha->id}' class='btn btn-primary bg-primary-subtle text-primary border-0 btn-sm show-modal'>
                <i class='fa-solid fa-magnifying-glass'></i></button>";

            $data[] = [
                'created_at' => $linha->created_at->format('d/m/Y H:i'),
                'produto' => e($linha->produto->nome),
                'tipo' => $linha->tipo === TipoMovimentacao::Entrada
                    ? '<span class="badge bg-success-subtle text-success">Entrada</span>'
                    : '<span class="badge bg-danger-subtle text-danger">Saída</span>',
                'quantidade' => $linha->quantidade,
                'saldo_anterior' => $linha->saldo_anterior,
                'saldo_posterior' => $linha->saldo_posterior,
                'unidade' => $linha->produto->unidade->sigla(),
                'observacao' => e(Str::limit($linha->observacao ?? '-', 30)),
                'buttons' => $show,
            ];
        }

        return response()->json([
            'draw' => $request->integer('draw'),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data' => $data,
        ]);
    }

    private function rules(): array
    {
        return [
            'produto_id' => ['required', 'integer', Rule::exists('produtos', 'id')->where('user_id', Auth::id())->where('ativo', 1)],
            'tipo' => ['required', Rule::enum(TipoMovimentacao::class)],
            'quantidade' => ['bail', 'required', 'numeric', 'decimal:0,3', 'gt:0', 'max:999999'],
            'observacao' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function create(): View
    {
        $produtos = $this->produto->doUsuario()->where('ativo', true)->orderBy('nome')->get();

        $return = [
            'produtos' => $produtos->mapWithKeys(fn ($produto) => [
                $produto->id => $produto->codigo === null ? $produto->nome : "{$produto->codigo} - {$produto->nome}",
            ]),
            'tipos' => TipoMovimentacao::opcoes(),
        ];

        return view('movimentacoes.create', $return);
    }

    public function store(Request $request): JsonResponse
    {
        $dados = $request->validate($this->rules());

        $produto = $this->produto->doUsuario()->findOrFail($dados['produto_id']);

        return response()->json($produto->movimentar($dados));
    }

    public function show(string $id): View
    {
        $return = [
            'movimentacao' => $this->movimentacao->doUsuario()->with('produto')->findOrFail($id),
        ];

        return view('movimentacoes.show', $return);
    }

    public function informacoes_produto(string $id): JsonResponse
    {
        $produto = $this->produto->doUsuario()->with('categoria')->findOrFail($id);

        return response()->json([
            'saldo_atual' => str_replace('.', ',', (float) $produto->saldo_atual).' '.$produto->unidade->sigla(),
            'categoria' => $produto->categoria->nome,
        ]);
    }
}
