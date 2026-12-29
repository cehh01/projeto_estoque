<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categorias')->insertOrIgnore([
            ['nome' => 'Alimentos'],
            ['nome' => 'Hortifruti'],
            ['nome' => 'Bebidas'],
            ['nome' => 'Higiene e beleza'],
            ['nome' => 'Limpeza'],
            ['nome' => 'Roupas e acessórios'],
            ['nome' => 'Papelaria'],
            ['nome' => 'Eletrônicos'],
            ['nome' => 'Ferramentas e materiais'],
            ['nome' => 'Embalagens'],
            ['nome' => 'Matéria-prima'],
            ['nome' => 'Outros'],
        ]);
    }
}
