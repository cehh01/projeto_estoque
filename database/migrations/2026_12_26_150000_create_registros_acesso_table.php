<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros_acesso', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('rota', 50);
            $table->timestamp('acessado_em')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_acesso');
    }
};
