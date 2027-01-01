@extends('layouts.app')
@section('page-title', 'Produtos')
@section('content')
    <x-main>
        <x-slot name="page_buttons">
            <x-button color="success" size="sm" icon="fa-plus" class="add-modal">Novo Produto</x-button>
        </x-slot>
        <div class="row">
            <x-select name="produto" id="filtro_produto" label="Produtos" :data="$produtos" cols="3" />
            <x-select name="categoria" id="filtro_categoria" label="Categoria" :data="$categorias" cols="3" />
            <x-select name="status" id="filtro_status" label="Status" :data="$status" cols="3" />
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle w-100" id="postTable" aria-describedby="pageTitle">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th scope="col" class="fw-semibold">Código</th>
                            <th scope="col" class="fw-semibold">Nome</th>
                            <th scope="col" class="fw-semibold">Categoria</th>
                            <th scope="col" class="fw-semibold">Saldo atual</th>
                            <th scope="col" class="fw-semibold">Estoque Min.</th>
                            <th scope="col" class="fw-semibold">Status</th>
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
        const url = 'produtos';
        var id;

        const quantidade = (valor, tipo, linha) => `${Number(valor).toLocaleString('pt-BR')} ${linha.unidade}`;

        const table = $('#postTable').DataTable({
            serverSide: true,
            ajax: {
                url : url + '/table_data',
                data: function (d) {
                    d.produto = $('#filtro_produto').val();
                    d.categoria = $('#filtro_categoria').val();
                    d.status = $('#filtro_status').val();
                },
            },
            typeDetect: false,
            columns: [
                { data: 'codigo' },
                { data: 'nome' },
                { data: 'categoria' },
                { data: 'saldo_atual', render: quantidade },
                { data: 'estoque_minimo', render: quantidade },
                { data: 'status' },
                { data: 'buttons', orderable: false, className: 'text-end' },
            ],
            order: [[1, 'asc']],
        });

         $('#filtro_produto, #filtro_categoria, #filtro_status').on('change', function () {
            table.draw();
        });

        $(document).on('click', '.add-modal', function () {
            $.get(url + '/create', function (data) {
                $('#modal-body').html(data);
                $('#Modal').modal('show');
            });
        });

        $(document).on('submit', '#addForm', function (event) {
            event.preventDefault();

            $.post(url, $(this).serialize(), function () {
                $('#Modal').modal('hide');
                toastr.success('Cadastrado com sucesso!', 'Alerta de Sucesso');
                table.draw(false);
            }, 'json');
        });

        $(document).on('click', '.edit-modal', function () {
            id = $(this).data('id');

            $.get(url + '/' + id + '/edit', function (data) {
                $('#modal-body').html(data);
                $('#Modal').modal('show');
            });
        });

        $(document).on('submit', '#updateForm', function (event) {
            event.preventDefault();

            $.post(url + '/' + id, $(this).serialize(), function () {
                $('#Modal').modal('hide');
                toastr.success('Editado com sucesso!', 'Alerta de Sucesso');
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

        $(document).on('click', '.movimentacao-modal', function () {
            id = $(this).data('id');

            $.get(url + '/' + id + '/movimentacao', function (data) {
                $('#modal-body').html(data);
                $('#Modal').modal('show');
            });
        });

        $(document).on('submit', '#movimentacaoForm', function (event) {
            event.preventDefault();

            $.post(url + '/' + id + '/movimentacao', $(this).serialize(), function () {
                $('#Modal').modal('hide');
                toastr.success('Movimentação salva com sucesso!', 'Alerta de Sucesso');
                table.draw(false);
            }, 'json');
        });

        $(document).on('click', '.delete-modal', function () {
            id = $(this).data('id');

            $.get(url + '/' + id, function (data) {
                $('#modal-body').html(data);
                $('#modal-body .modal-title').text('Excluir este produto?');
                $('#modal-body .modal-footer').append('<button type="submit" form="deleteForm" class="btn btn-danger">Excluir</button>');
                $('#Modal').modal('show');
            });
        });

        $(document).on('submit', '#deleteForm', function (event) {
            event.preventDefault();

            $.post(url + '/' + id, $(this).serialize(), function () {
                $('#Modal').modal('hide');
                toastr.success('Excluído com sucesso!', 'Alerta de Sucesso');
                table.draw(false);
            }, 'json');
        });
    </script>
@endsection
