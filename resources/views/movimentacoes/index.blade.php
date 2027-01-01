@extends('layouts.app')
@section('page-title', 'Movimentações')
@section('content')
    <x-main>
        <x-slot name="page_buttons">
            <x-button color="success" size="sm" icon="fa-plus" class="add-modal">Nova Movimentação</x-button>
        </x-slot>
        <div class="row">
            <x-input name="data_inicio" label="De" type="date" cols="3" />
            <x-input name="data_fim" label="Até" type="date" cols="3" />
            <x-select name="produto" id="filtro_produto" label="Produtos" :data="$produtos" cols="3" />
            <x-select name="tipo" id="filtro_tipo" label="Tipo" :data="$tipos" cols="3" />
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle w-100" id="postTable" aria-describedby="pageTitle">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th scope="col" class="fw-semibold">Data</th>
                            <th scope="col" class="fw-semibold">Produto</th>
                            <th scope="col" class="fw-semibold">Tipo</th>
                            <th scope="col" class="fw-semibold">Quantidade</th>
                            <th scope="col" class="fw-semibold">Saldo anterior</th>
                            <th scope="col" class="fw-semibold">Saldo posterior</th>
                            <th scope="col" class="fw-semibold">Observação</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal fade" id="Modal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-xl">
                <div class="modal-content" id="modal-body">
                </div>
            </div>
        </div>
    </x-main>
@endsection
@section('post-script')
    <script type="module">
        const url = 'movimentacoes';
        var id;

        const quantidade = (valor, tipo, linha) => `${Number(valor).toLocaleString('pt-BR')} ${linha.unidade}`;

        const table = $('#postTable').DataTable({
            serverSide: true,
            ajax: {
                url: url + '/table_data',
                data: function (d) {
                    d.data_inicio = $('#data_inicio').val();
                    d.data_fim = $('#data_fim').val();
                    d.tipo = $('#filtro_tipo').val();
                    d.produto = $('#filtro_produto').val();
                },
            },
            columns: [
                { data: 'created_at' },
                { data: 'produto' },
                { data: 'tipo' },
                { data: 'quantidade', render: quantidade },
                { data: 'saldo_anterior', render: quantidade },
                { data: 'saldo_posterior', render: quantidade },
                { data: 'observacao' },
                { data: 'buttons', orderable: false, className: 'text-end' },
            ],
            order: [[0, 'desc']],
        });

        $('#data_inicio, #data_fim, #filtro_tipo, #filtro_produto').on('change', function () {
            table.draw();
        });

        $(document).on('click', '.add-modal', function () {
            $.get(url + '/create', function (data) {
                $('#modal-body').html(data);
                $('#Modal').modal('show');
            });
        });

        $(document).on('change', '#produto_id', function () {
            id = $(this).val();
            $('#saldo_atual, #categoria').val('');

            if (id) {
                $.get(url + '/informacoes_produto/' + id, function (data) {
                    $('#saldo_atual').val(data.saldo_atual);
                    $('#categoria').val(data.categoria);
                });
            }
        });

        $(document).on('submit', '#addForm', function (event) {
            event.preventDefault();

            $.post(url, $(this).serialize(), function () {
                $('#Modal').modal('hide');
                toastr.success('Movimentação salva com sucesso!', 'Alerta de Sucesso');
                table.draw(false);
            }, 'json');
        });

        $(document).on('click', '.show-modal', function () {
            id = $(this).data('id');

            $.get(url + '/' + id, function (data) {
                $('#modal-body').html(data);
                $('#Modal').modal('show');
            });
        });
    </script>
@endsection
