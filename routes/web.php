<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Feedbacks\FeedbacksController;
use App\Http\Controllers\Movimentacoes\MovimentacoesController;
use App\Http\Controllers\Produtos\ProdutosController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrosAcesso\RegistrosAcessoController;
use App\Http\Middleware\RegistrarAcesso;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['auth', 'verified', RegistrarAcesso::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/table_data', [DashboardController::class, 'table_data'])->name('dashboard.table_data');

    Route::get('/produtos/table_data', [ProdutosController::class, 'table_data'])->name('produtos.table_data');
    Route::get('/produtos/{id}/movimentacao', [ProdutosController::class, 'movimentacao'])->name('produtos.movimentacao');
    Route::post('/produtos/{id}/movimentacao', [ProdutosController::class, 'movimentacao_salva'])->name('produtos.movimentacao_salva');
    Route::resource('produtos', ProdutosController::class)->names(['index' => 'produtos'])->parameters(['produtos' => 'id']);

    Route::get('/movimentacoes/table_data', [MovimentacoesController::class, 'table_data'])->name('movimentacoes.table_data');
    Route::get('/movimentacoes/informacoes_produto/{id}', [MovimentacoesController::class, 'informacoes_produto'])->name('movimentacoes.informacoes_produto');
    Route::resource('movimentacoes', MovimentacoesController::class)->only(['index', 'create', 'store', 'show'])->names(['index' => 'movimentacoes'])->parameters(['movimentacoes' => 'id']);

    Route::get('/feedbacks/table_data', [FeedbacksController::class, 'table_data'])->name('feedbacks.table_data');
    Route::resource('feedbacks', FeedbacksController::class)->only(['index', 'create', 'store', 'show'])->names(['index' => 'feedbacks'])->parameters(['feedbacks' => 'id'])->middlewareFor('store', 'throttle:5,1');

    Route::get('/registros_acesso', [RegistrosAcessoController::class, 'index'])->name('registros_acesso')->can('admin');
    Route::get('/registros_acesso/table_data', [RegistrosAcessoController::class, 'table_data'])->name('registros_acesso.table_data')->can('admin');
});

Route::middleware(['auth', RegistrarAcesso::class])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
