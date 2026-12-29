<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('categoria_id')->constrained()->restrictOnDelete();
            $table->string('codigo', 30)->nullable();
            $table->string('nome', 120);
            $table->unsignedTinyInteger('unidade');
            $table->decimal('saldo_atual', total: 12, places: 3)->default(0);
            $table->decimal('estoque_minimo', total: 12, places: 3)->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'codigo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
