<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimentacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produto_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('tipo');
            $table->decimal('quantidade', total: 12, places: 3);
            $table->decimal('saldo_anterior', total: 12, places: 3);
            $table->decimal('saldo_posterior', total: 12, places: 3);
            $table->string('observacao')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimentacoes');
    }
};
