<?php

namespace Database\Factories;

use App\Enums\UnidadeMedida;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produto>
 */
class ProdutoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'categoria_id' => Categoria::factory(),
            'codigo' => fake()->unique()->bothify('??-####'),
            'nome' => fake()->words(2, true),
            'unidade' => UnidadeMedida::Unidade,
            'saldo_atual' => 10,
            'estoque_minimo' => 5,
            'ativo' => true,
        ];
    }

    public function inativo(): static
    {
        return $this->state(['ativo' => false]);
    }
}
