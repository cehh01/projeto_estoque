<?php

namespace Tests\Feature\Movimentacoes;

use App\Enums\TipoMovimentacao;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MovimentacoesControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/movimentacoes')->assertRedirect('/login');
    }

    #[DataProvider('movimentacoesValidas')]
    public function test_updates_balance_and_records_movement(TipoMovimentacao $tipo, string $quantidade, string $saldo): void
    {
        $produto = Produto::factory()->create(['saldo_atual' => 10]);

        $this->actingAs($produto->usuario)
            ->postJson('/movimentacoes', ['produto_id' => $produto->id, 'tipo' => $tipo->value, 'quantidade' => $quantidade])
            ->assertSuccessful();

        $this->assertSame($saldo, $produto->refresh()->saldo_atual);

        $movimentacao = $produto->movimentacoes()->sole();
        $this->assertSame($produto->user_id, $movimentacao->user_id);
        $this->assertSame('10.000', $movimentacao->saldo_anterior);
        $this->assertSame($saldo, $movimentacao->saldo_posterior);
    }

    public static function movimentacoesValidas(): array
    {
        return [
            'entrada soma' => [TipoMovimentacao::Entrada, '2.5', '12.500'],
            'saída subtrai' => [TipoMovimentacao::Saida, '2.125', '7.875'],
            'saída igual ao saldo zera' => [TipoMovimentacao::Saida, '10', '0.000'],
        ];
    }

    public function test_rejects_output_greater_than_balance(): void
    {
        $produto = Produto::factory()->create(['saldo_atual' => 10]);

        $this->actingAs($produto->usuario)
            ->postJson('/movimentacoes', ['produto_id' => $produto->id, 'tipo' => TipoMovimentacao::Saida->value, 'quantidade' => '10.001'])
            ->assertOnlyJsonValidationErrors(['quantidade' => 'Quantidade de saída indisponível no estoque!']);

        $this->assertSame('10.000', $produto->refresh()->saldo_atual);
        $this->assertDatabaseEmpty('movimentacoes');
    }

    #[DataProvider('quantidadesInvalidas')]
    public function test_rejects_invalid_quantity(mixed $quantidade): void
    {
        $produto = Produto::factory()->create();

        $this->actingAs($produto->usuario)
            ->postJson('/movimentacoes', ['produto_id' => $produto->id, 'tipo' => TipoMovimentacao::Entrada->value, 'quantidade' => $quantidade])
            ->assertOnlyJsonValidationErrors('quantidade');

        $this->assertDatabaseEmpty('movimentacoes');
    }

    public static function quantidadesInvalidas(): array
    {
        return [
            'vazia' => [null],
            'zero' => [0],
            'negativa' => [-1],
            'quatro casas decimais' => ['1.2345'],
            'texto' => ['abc'],
            'acima do limite' => [1000000],
        ];
    }

    public function test_rejects_product_of_another_user(): void
    {
        $produto = Produto::factory()->create();

        $this->actingAs(User::factory()->create())
            ->postJson('/movimentacoes', ['produto_id' => $produto->id, 'tipo' => TipoMovimentacao::Entrada->value, 'quantidade' => 1])
            ->assertOnlyJsonValidationErrors('produto_id');

        $this->assertDatabaseEmpty('movimentacoes');
    }

    public function test_rejects_inactive_product(): void
    {
        $produto = Produto::factory()->inativo()->create();

        $this->actingAs($produto->usuario)
            ->postJson('/movimentacoes', ['produto_id' => $produto->id, 'tipo' => TipoMovimentacao::Entrada->value, 'quantidade' => 1])
            ->assertOnlyJsonValidationErrors('produto_id');

        $this->assertDatabaseEmpty('movimentacoes');
    }

    public function test_returns_404_for_movement_of_another_user(): void
    {
        $movimentacao = Produto::factory()->create()->movimentar(['tipo' => TipoMovimentacao::Entrada, 'quantidade' => 1]);

        $this->actingAs(User::factory()->create())
            ->get("/movimentacoes/{$movimentacao->id}")
            ->assertNotFound();
    }

    public function test_lists_only_movements_of_logged_user(): void
    {
        $produto = Produto::factory()->create(['nome' => 'Cebola']);
        $produto->movimentar(['tipo' => TipoMovimentacao::Entrada, 'quantidade' => 1]);
        Produto::factory()->create()->movimentar(['tipo' => TipoMovimentacao::Entrada, 'quantidade' => 1]);

        $this->actingAs($produto->usuario)
            ->getJson('/movimentacoes/table_data')
            ->assertOk()
            ->assertJsonPath('recordsTotal', 1)
            ->assertJsonPath('data.0.produto', 'Cebola');
    }

    public function test_product_filter_offers_only_products_of_logged_user(): void
    {
        $produto = Produto::factory()->create(['nome' => 'Cebola']);
        Produto::factory()->create(['nome' => 'Produto alheio']);

        $this->actingAs($produto->usuario)
            ->get('/movimentacoes')
            ->assertOk()
            ->assertSee('Cebola')
            ->assertDontSee('Produto alheio');
    }

    public function test_filters_movements_by_product(): void
    {
        $cebola = Produto::factory()->create(['nome' => 'Cebola']);
        $tomate = Produto::factory()->for($cebola->usuario, 'usuario')->create(['nome' => 'Tomate']);
        $cebola->movimentar(['tipo' => TipoMovimentacao::Entrada, 'quantidade' => 1]);
        $tomate->movimentar(['tipo' => TipoMovimentacao::Entrada, 'quantidade' => 1]);

        $resposta = $this->actingAs($cebola->usuario)->getJson("/movimentacoes/table_data?produto={$tomate->id}");

        $resposta->assertOk();
        $this->assertSame(['Tomate'], $resposta->json('data.*.produto'));
    }

    #[DataProvider('filtros')]
    public function test_filters_movements_by_period_and_type(array $filtros, array $quantidades): void
    {
        $produto = Produto::factory()->create();
        $this->travelTo('2026-12-01 08:00:00');
        $produto->movimentar(['tipo' => TipoMovimentacao::Entrada, 'quantidade' => 1]);
        $this->travelTo('2026-12-10 23:59:00');
        $produto->movimentar(['tipo' => TipoMovimentacao::Saida, 'quantidade' => 2]);
        $this->travelTo('2026-12-20 08:00:00');
        $produto->movimentar(['tipo' => TipoMovimentacao::Entrada, 'quantidade' => 3]);

        $resposta = $this->actingAs($produto->usuario)->getJson('/movimentacoes/table_data?'.http_build_query($filtros));

        $resposta->assertOk();
        $this->assertSame($quantidades, $resposta->json('data.*.quantidade'));
    }

    public static function filtros(): array
    {
        return [
            'a partir de uma data' => [['data_inicio' => '2026-12-10'], ['3.000', '2.000']],
            'até o fim de uma data' => [['data_fim' => '2026-12-10'], ['2.000', '1.000']],
            'somente saídas' => [['tipo' => TipoMovimentacao::Saida->value], ['2.000']],
        ];
    }
}
