<?php

namespace App\Http\Controllers\Feedbacks;

use App\Enums\TipoFeedback;
use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

use function Illuminate\Support\defer;

class FeedbacksController extends Controller
{
    public function __construct(
        private Feedback $feedback,
    ) {}

    public function index(): View
    {
        return view('feedbacks.index');
    }

    public function table_data(Request $request): JsonResponse
    {
        $columns = [
            'created_at',
            'tipo',
            'mensagem',
        ];

        $linhas = $this->feedback->doUsuario();

        $totalData = $linhas->count();

        if ($request->filled('search.value')) {
            $search = $request->input('search.value');

            $linhas->where('mensagem', 'like', "%{$search}%");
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
                'tipo' => "<span class='badge bg-{$linha->tipo->cor()}-subtle text-{$linha->tipo->cor()}'>{$linha->tipo->label()}</span>",
                'mensagem' => e(Str::limit($linha->mensagem, 60)),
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
            'tipo' => ['required', Rule::enum(TipoFeedback::class)],
            'mensagem' => ['required', 'string', 'max:1000'],
        ];
    }

    public function create(): View
    {
        $return = [
            'tipos' => TipoFeedback::opcoes(),
        ];

        return view('feedbacks.create', $return);
    }

    public function store(Request $request): JsonResponse
    {
        $this->feedback->fill($request->validate($this->rules()));
        $this->feedback->usuario()->associate(Auth::user());
        $this->feedback->save();

        defer(fn () => $this->feedback->criarIssue());

        return response()->json($this->feedback);
    }

    public function show(string $id): View
    {
        $return = [
            'feedback' => $this->feedback->doUsuario()->findOrFail($id),
        ];

        return view('feedbacks.show', $return);
    }
}
