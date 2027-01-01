<?php

namespace Tests\Feature\Produtos;

use App\Enums\TipoMovimentacao;
use App\Enums\UnidadeMedida;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProdutosControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/produtos')->assertRedirect('/login');
    }

    public function test_creates_product_for_logged_user_and_ignores_sent_owner_and_balance(): void
    {
        $user = User::factory()->create();
        $outro = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/produtos', $this->dados(['nome' => 'Cebola', 'user_id' => $outro->id, 'saldo_atual' => 500]))
            ->assertSuccessful();

        $produto = Produto::sole();
        $this->assertSame('Cebola', $produto->nome);
        $this->assertSame($user->id, $produto->user_id);
        $this->assertSame('0.000', $produto->saldo_atual);
    }

    public function test_rejects_empty_product(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/produtos', [])
            ->assertOnlyJsonValidationErrors(['nome', 'categoria_id', 'unidade', 'estoque_minimo']);

        $this->assertDatabaseEmpty('produtos');
    }

    public function test_rejects_code_already_used_by_same_user(): void
    {
        $produto = Produto::factory()->create(['codigo' => 'HF-01']);

        $this->actingAs($produto->usuario)
            ->postJson('/produtos', $this->dados(['codigo' => 'HF-01']))
            ->assertOnlyJsonValidationErrors('codigo');

        $this->assertDatabaseCount('produtos', 1);
    }

    public function test_accepts_code_used_by_another_user(): void
    {
        Produto::factory()->create(['codigo' => 'HF-01']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/produtos', $this->dados(['codigo' => 'HF-01']))
            ->assertSuccessful();

        $this->assertDatabaseHas('produtos', ['user_id' => $user->id, 'codigo' => 'HF-01']);
    }

    public function test_updates_product_keeping_its_own_code(): void
    {
        $produto = Produto::factory()->create(['codigo' => 'HF-01']);

        $this->actingAs($produto->usuario)
            ->putJson("/produtos/{$produto->id}", $this->dados(['codigo' => 'HF-01', 'nome' => 'Cebola roxa', 'ativo' => 0]))
            ->assertSuccessful();

        $produto->refresh();
        $this->assertSame('Cebola roxa', $produto->nome);
        $this->assertFalse($produto->ativo);
    }

    public function test_deletes_product_without_movements(): void
    {
        $produto = Produto::factory()->create();

        $this->actingAs($produto->usuario)->deleteJson("/produtos/{$produto->id}")->assertSuccessful();

        $this->assertModelMissing($produto);
    }

    public function test_returns_404_when_deleting_product_with_movements(): void
    {
        $produto = Produto::factory()->create();
        $produto->movimentar(['tipo' => TipoMovimentacao::Entrada, 'quantidade' => 1]);

        $this->actingAs($produto->usuario)->deleteJson("/produtos/{$produto->id}")->assertNotFound();

        $this->assertModelExists($produto);
    }

    #[DataProvider('rotasDoProduto')]
    public function test_returns_404_for_product_of_another_user(string $metodo, string $caminho): void
    {
        $produto = Produto::factory()->create(['nome' => 'Cebola']);

        $this->actingAs(User::factory()->create())
            ->json($metodo, "/produtos/{$produto->id}{$caminho}", $this->dados(['tipo' => 1, 'quantidade' => 1]))
            ->assertNotFound();

        $this->assertDatabaseHas('produtos', ['id' => $produto->id, 'nome' => 'Cebola', 'saldo_atual' => 10]);
    }

    public static function rotasDoProduto(): array
    {
        return [
            'visualizar' => ['GET', ''],
            'abrir edição' => ['GET', '/edit'],
            'alterar' => ['PUT', ''],
            'excluir' => ['DELETE', ''],
            'abrir movimentação' => ['GET', '/movimentacao'],
            'movimentar' => ['POST', '/movimentacao'],
        ];
    }

    public function test_moves_stock_from_product_screen(): void
    {
        $produto = Produto::factory()->create(['saldo_atual' => 10]);

        $this->actingAs($produto->usuario)
            ->postJson("/produtos/{$produto->id}/movimentacao", ['tipo' => TipoMovimentacao::Saida->value, 'quantidade' => 4])
            ->assertSuccessful();

        $this->assertSame('6.000', $produto->refresh()->saldo_atual);
        $this->assertDatabaseCount('movimentacoes', 1);
    }

    public function test_returns_404_when_moving_inactive_product(): void
    {
        $produto = Produto::factory()->inativo()->create();

        $this->actingAs($produto->usuario)
            ->postJson("/produtos/{$produto->id}/movimentacao", ['tipo' => TipoMovimentacao::Entrada->value, 'quantidade' => 4])
            ->assertNotFound();

        $this->assertDatabaseEmpty('movimentacoes');
    }

    public function test_lists_only_products_of_logged_user_with_escaped_name(): void
    {
        $produto = Produto::factory()->create(['nome' => '<b>Cebola</b>']);
        Produto::factory()->create();

        $this->actingAs($produto->usuario)
            ->getJson('/produtos/table_data')
            ->assertOk()
            ->assertJsonPath('recordsTotal', 1)
            ->assertJsonPath('data.0.nome', '&lt;b&gt;Cebola&lt;/b&gt;');
    }

    public function test_product_filter_offers_only_products_of_logged_user(): void
    {
        $produto = Produto::factory()->create(['nome' => 'Cebola']);
        Produto::factory()->create(['nome' => 'Produto alheio']);

        $this->actingAs($produto->usuario)
            ->get('/produtos')
            ->assertOk()
            ->assertSee('Cebola')
            ->assertDontSee('Produto alheio');
    }

    public function test_filters_products_by_product_category_and_status(): void
    {
        $cebola = Produto::factory()->create(['nome' => 'Cebola']);
        $suco = Produto::factory()->for($cebola->usuario, 'usuario')->inativo()->create(['nome' => 'Suco']);
        $this->actingAs($cebola->usuario);

        $filtros = [
            'Cebola' => ["produto={$cebola->id}", "categoria={$cebola->categoria_id}", 'status=1'],
            'Suco' => ["produto={$suco->id}", "categoria={$suco->categoria_id}", 'status=0'],
        ];

        foreach ($filtros as $nome => $consultas) {
            foreach ($consultas as $consulta) {
                $this->assertSame([$nome], $this->getJson("/produtos/table_data?{$consulta}")->json('data.*.nome'), $consulta);
            }
        }
    }

    private function dados(array $dados = []): array
    {
        return [
            'nome' => 'Tomate',
            'codigo' => null,
            'categoria_id' => Categoria::factory()->create()->id,
            'unidade' => UnidadeMedida::Quilo->value,
            'estoque_minimo' => 2.5,
            ...$dados,
        ];
    }
}
