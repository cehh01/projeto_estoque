@extends('layouts.app')
@section('page-title', 'Deixe sua sugestão')
@section('content')
    <x-main>
        <x-slot name="page_buttons">
            <x-button color="success" size="sm" icon="fa-plus" class="add-modal">Novo Feedback</x-button>
        </x-slot>
        <div class="card border-0 shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle w-100" id="postTable" aria-describedby="pageTitle">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th scope="col" class="fw-semibold">Data</th>
                            <th scope="col" class="fw-semibold">Tipo</th>
                            <th scope="col" class="fw-semibold">Mensagem</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal fade" id="Modal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" id="modal-body">
                </div>
            </div>
        </div>
    </x-main>
@endsection
@section('post-script')
    <script type="module">
        const url = 'feedbacks';
        var id;

        const table = $('#postTable').DataTable({
            serverSide: true,
            ajax: url + '/table_data',
            typeDetect: false,
            columns: [
                { data: 'created_at' },
                { data: 'tipo' },
                { data: 'mensagem' },
                { data: 'buttons', orderable: false, className: 'text-end' },
            ],
            order: [[0, 'desc']],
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
                toastr.success('Feedback enviado com sucesso!', 'Alerta de Sucesso');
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
