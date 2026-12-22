@extends('layouts.app')
@section('page-title', 'Produtos')
@section('content')
    <main class="container-fluid">
        @section('page-buttons')
            <button class="btn btn-success btn-sm text-white add-modal">Cadastrar</button>
        @endsection
        <div class="table-responsive">
            <table class="table table-hover table-striped w-100" id="postTable" aria-describedby="pageTitle">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Categoria</th>
                        <th scope="col">Saldo atual</th>
                        <th scope="col">Estoque Min.</th>
                        <th scope="col">Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
        <div class="modal fade" id="Modal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-xl">
                <div class="modal-content" id="modal-body">
                </div>
            </div>
        </div>
    </main>
@endsection
