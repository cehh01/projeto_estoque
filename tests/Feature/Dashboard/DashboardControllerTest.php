<?php

namespace Tests\Feature\Dashboard;

use App\Enums\TipoMovimentacao;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_cards_count_only_active_products_of_logged_user(): void
    {
        $user = $this->userComProdutos();
        Produto::factory()->create(['saldo_atual' => 0]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('total_produtos', 4)
            ->assertViewHas('estoque_baixo', 2)
            ->assertViewHas('sem_estoque', 1);
    }

    public function test_card_counts_only_movements_of_today(): void
    {
        $produto = Produto::factory()->create();
        $this->travelTo('2026-12-09 23:59:00');
        $produto->movimentar(['tipo' => TipoMovimentacao::Entrada, 'quantidade' => 1]);
        $this->travelTo('2026-12-10 00:01:00');
        $produto->movimentar(['tipo' => TipoMovimentacao::Entrada, 'quantidade' => 1]);

        $this->actingAs($produto->usuario)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('movimentacoes_hoje', 1);
    }

    public function test_lists_products_at_or_below_minimum_starting_with_lowest_balance(): void
    {
        $user = $this->userComProdutos();

        $resposta = $this->actingAs($user)->getJson('/dashboard/table_data');

        $resposta->assertOk();
        $this->assertSame(['Zerado', 'Baixo', 'No mínimo'], $resposta->json('data.*.nome'));
    }

    private function userComProdutos(): User
    {
        $user = User::factory()->create();

        Produto::factory()->for($user, 'usuario')->create(['nome' => 'Normal', 'saldo_atual' => 5.001, 'estoque_minimo' => 5]);
        Produto::factory()->for($user, 'usuario')->create(['nome' => 'No mínimo', 'saldo_atual' => 5, 'estoque_minimo' => 5]);
        Produto::factory()->for($user, 'usuario')->create(['nome' => 'Baixo', 'saldo_atual' => 2, 'estoque_minimo' => 5]);
        Produto::factory()->for($user, 'usuario')->create(['nome' => 'Zerado', 'saldo_atual' => 0, 'estoque_minimo' => 5]);
        Produto::factory()->for($user, 'usuario')->inativo()->create(['nome' => 'Inativo', 'saldo_atual' => 0]);

        return $user;
    }
}
