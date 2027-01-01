@extends('layouts.app')
@section('page-title', 'Registros de acesso')
@section('content')
    <x-main>
        <div class="row d-print-none">
            <x-input name="data_inicio" label="De" type="date" cols="3" />
            <x-input name="data_fim" label="Até" type="date" cols="3" />
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle w-100" id="postTable" aria-describedby="pageTitle">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th scope="col" class="fw-semibold">Usuário</th>
                            <th scope="col" class="fw-semibold">Tela</th>
                            <th scope="col" class="fw-semibold">Data do acesso</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </x-main>
@endsection
@section('post-script')
    <script type="module">
        const url = 'registros_acesso';

        const table = $('#postTable').DataTable({
            layout: {
                topEnd: {
                    buttons: [
                        { text: 'Exportar PDF', action: () => window.print() },
                    ],
                },
            },
            lengthMenu: [10, 25, 50, 100, -1],
            serverSide: true,
            ajax: {
                url: url + '/table_data',
                data: function (d) {
                    d.data_inicio = $('#data_inicio').val();
                    d.data_fim = $('#data_fim').val();
                },
            },
            searching: false,
            columns: [
                { data: 'usuario', orderable: false },
                { data: 'tela', orderable: false },
                { data: 'acessado_em' },
            ],
            order: [[2, 'desc']],
        });

        $('#data_inicio, #data_fim').on('change', function () {
            table.draw();
        });
    </script>
@endsection
