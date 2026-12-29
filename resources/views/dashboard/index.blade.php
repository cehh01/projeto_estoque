@extends('layouts.app')
@section('page-title', 'Dashboard')
@section('content')
    <x-main>
        <div class="row g-3 mb-4">
            <x-card title="Produtos ativos" :value="$total_produtos" icon="fa-clipboard" color="primary" />
            <x-card title="Estoque baixo" :value="$estoque_baixo" icon="fa-bell" color="warning" />
            <x-card title="Sem estoque" :value="$sem_estoque" icon="fa-circle-xmark" color="danger" />
            <x-card title="Movimentações hoje" :value="$movimentacoes_hoje" icon="fa-calendar-check" color="success" />
        </div>
        <div class="row g-3">
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-body-secondary">Produtos com estoque baixo</h6>
                        <a href="{{ route('produtos') }}" class="btn btn-outline-secondary btn-sm">Ver produtos</a>
                    </div>
                    <div class="card-body pt-0 table-responsive d-flex flex-column">
                        <table class="table table-hover align-middle w-100" id="estoqueTable">
                            <thead class="table-light text-uppercase small">
                                <tr>
                                    <th scope="col" class="fw-semibold">Código</th>
                                    <th scope="col" class="fw-semibold">Produto</th>
                                    <th scope="col" class="fw-semibold">Saldo atual</th>
                                    <th scope="col" class="fw-semibold">Estoque Min.</th>
                                    <th scope="col" class="fw-semibold">Situação</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-body-secondary">Últimas movimentações</h6>
                        <a href="{{ route('movimentacoes') }}" class="btn btn-outline-secondary btn-sm">Ver movimentações</a>
                    </div>
                    <div class="card-body pt-0 table-responsive d-flex flex-column">
                        <table class="table table-hover align-middle w-100" id="movimentacoesTable">
                            <thead class="table-light text-uppercase small">
                                <tr>
                                    <th scope="col" class="fw-semibold">Data</th>
                                    <th scope="col" class="fw-semibold">Produto</th>
                                    <th scope="col" class="fw-semibold">Tipo</th>
                                    <th scope="col" class="fw-semibold">Quantidade</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </x-main>
    @if (session('boas_vindas'))
        @include('dashboard.boas_vindas')
    @endif
@endsection
@section('post-script')
    <script type="module">
        const url = 'dashboard';

        const quantidade = (valor, tipo, linha) => `${Number(valor).toLocaleString('pt-BR')} ${linha.unidade}`;

        $('#estoqueTable').DataTable({
            serverSide: true,
            ajax: url + '/table_data',
            typeDetect: false,
            pageLength: 5,
            searching: false,
            layout: { topStart: null, topEnd: null },
            columns: [
                { data: 'codigo' },
                { data: 'nome' },
                { data: 'saldo_atual', render: quantidade },
                { data: 'estoque_minimo', render: quantidade },
                { data: 'situacao', orderable: false },
            ],
            order: [[2, 'asc']],
        });

        $('#movimentacoesTable').DataTable({
            serverSide: true,
            ajax: 'movimentacoes/table_data',
            pageLength: 5,
            searching: false,
            layout: { topStart: null, topEnd: null },
            columns: [
                { data: 'created_at' },
                { data: 'produto' },
                { data: 'tipo' },
                { data: 'quantidade', render: quantidade },
            ],
            order: [[0, 'desc']],
        });

        $('.dt-container').addClass('d-flex flex-column flex-grow-1');
        $('.dt-paging').closest('.row').addClass('mt-auto pt-2');
    </script>
@endsection
