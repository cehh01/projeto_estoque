<?php

namespace App\Http\Controllers\Produtos;

use App\Enums\TipoMovimentacao;
use App\Enums\UnidadeMedida;
use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdutosController extends Controller
{
    public function __construct(
        private Produto $produto,
        private Categoria $categoria,
    ) {}

    public function index(): View
    {
        $return = [
            'produtos' => $this->produto->doUsuario()->orderBy('nome')->pluck('nome', 'id'),
            'categorias' => $this->categoria->pluck('nome', 'id'),
            'status' => [1 => 'Ativo', 0 => 'Inativo'],
        ];

        return view('produtos.index', $return);
    }

    public function table_data(Request $request): JsonResponse
    {
        $columns = [
            'codigo',
            'nome',
            'categoria_id',
            'saldo_atual',
            'estoque_minimo',
            'ativo',
        ];

        $linhas = $this->produto->doUsuario()->with('categoria')->withExists('movimentacoes');

        $totalData = $linhas->count();

        if ($request->filled('search.value')) {
            $search = $request->input('search.value');

            $linhas->where(function ($query) use ($search) {
                $query->where('nome', 'like', "%{$search}%")
                    ->orWhere('codigo', 'like', "%{$search}%")
                    ->orWhereRelation('categoria', 'nome', 'like', "%{$search}%");
            });
        }

        if ($request->filled('produto')) {
            $linhas->where('id', $request->input('produto'));
        }

        if ($request->filled('categoria')) {
            $linhas->where('categoria_id', $request->input('categoria'));
        }

        if ($request->filled('status')) {
            $linhas->where('ativo', $request->input('status'));
        }

        $totalFiltered = $linhas->count();

        $column = $columns[$request->integer('order.0.column', 1)] ?? 'nome';
        $direction = $request->input('order.0.dir') === 'desc' ? 'desc' : 'asc';

        $linhas = $linhas->orderBy($column, $direction)
            ->orderBy('id')
            ->offset(max($request->integer('start'), 0))
            ->limit(min(max($request->integer('length', 10), 1), 100))
            ->get();

        $data = [];

        foreach ($linhas as $linha) {
            $movimentacao = '';
            $delete = '';

            $show = "<button type='button' title='Visualizar' data-id='{$linha->id}' class='btn btn-primary bg-primary-subtle text-primary border-0 btn-sm show-modal'>
                <i class='fa-solid fa-magnifying-glass'></i></button>";

            $edit = "<button type='button' title='Editar' data-id='{$linha->id}' class='btn btn-warning bg-warning-subtle text-warning-emphasis border-0 btn-sm edit-modal'>
                <i class='fa-solid fa-pencil'></i></button>";

            if ($linha->ativo) {
                $movimentacao = "<button type='button' title='Movimentar' data-id='{$linha->id}' class='btn btn-success bg-success-subtle text-success border-0 btn-sm movimentacao-modal'>
                    <i class='fa-solid fa-right-left'></i></button>";
            }

            if (! $linha->movimentacoes_exists) {
                $delete = "<button type='button' title='Excluir' data-id='{$linha->id}' class='btn btn-danger bg-danger-subtle text-danger border-0 btn-sm delete-modal'>
                    <i class='fa-solid fa-trash'></i></button>";
            }

            $data[] = [
                'codigo' => e($linha->codigo ?? '-'),
                'nome' => e($linha->nome),
                'categoria' => e($linha->categoria->nome),
                'saldo_atual' => $linha->saldo_atual,
                'estoque_minimo' => $linha->estoque_minimo,
                'unidade' => $linha->unidade->sigla(),
                'status' => $linha->ativo
                    ? '<span class="badge bg-success-subtle text-success">Ativo</span>'
                    : '<span class="badge bg-danger-subtle text-danger">Inativo</span>',
                'buttons' => "{$movimentacao} {$show} {$edit} {$delete}",
            ];
        }

        return response()->json([
            'draw' => $request->integer('draw'),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data' => $data,
        ]);
    }

    private function rules(?Produto $produto = null): array
    {
        return [
            'nome' => ['required', 'string', 'max:120'],
            'codigo' => ['nullable', 'string', 'max:30', Rule::unique('produtos')->where('user_id', Auth::id())->ignore($produto)],
            'categoria_id' => ['required', 'integer', Rule::exists('categorias', 'id')],
            'unidade' => ['required', Rule::enum(UnidadeMedida::class)],
            'estoque_minimo' => ['required', 'numeric', 'decimal:0,3', 'min:0', 'max:999999999'],
            'ativo' => ['sometimes', 'required', 'boolean'],
        ];
    }

    public function create(): View
    {
        $return = [
            'categorias' => $this->categoria->orderBy('nome')->pluck('nome', 'id'),
            'unidades' => UnidadeMedida::opcoes(),
        ];

        return view('produtos.create', $return);
    }

    public function store(Request $request): JsonResponse
    {
        $this->produto->fill($request->validate($this->rules()));
        $this->produto->usuario()->associate(Auth::user());
        $this->produto->save();

        return response()->json($this->produto);
    }

    public function edit(string $id): View
    {
        $return = [
            'produto' => $this->produto->doUsuario()->findOrFail($id),
            'categorias' => $this->categoria->orderBy('nome')->pluck('nome', 'id'),
            'unidades' => UnidadeMedida::opcoes(),
        ];

        return view('produtos.edit', $return);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $produto = $this->produto->doUsuario()->findOrFail($id);

        $produto->update($request->validate($this->rules($produto)));

        return response()->json($produto);
    }

    public function show(string $id): View
    {
        $return = [
            'produto' => $this->produto->doUsuario()->with('categoria')->findOrFail($id),
        ];

        return view('produtos.show', $return);
    }

    public function destroy(string $id): JsonResponse
    {
        $produto = $this->produto->doUsuario()->whereDoesntHave('movimentacoes')->findOrFail($id);
        $produto->delete();

        return response()->json($produto);
    }

    public function movimentacao(string $id): View
    {
        $return = [
            'produto' => $this->produto->doUsuario()->where('ativo', true)->findOrFail($id),
            'tipos' => TipoMovimentacao::opcoes(),
        ];

        return view('produtos.movimentacao', $return);
    }

    public function movimentacao_salva(Request $request, string $id): JsonResponse
    {
        $produto = $this->produto->doUsuario()->where('ativo', true)->findOrFail($id);

        $dados = $request->validate([
            'tipo' => ['required', Rule::enum(TipoMovimentacao::class)],
            'quantidade' => ['bail', 'required', 'numeric', 'decimal:0,3', 'gt:0', 'max:999999'],
            'observacao' => ['nullable', 'string', 'max:255'],
        ]);

        return response()->json($produto->movimentar($dados));
    }
}
