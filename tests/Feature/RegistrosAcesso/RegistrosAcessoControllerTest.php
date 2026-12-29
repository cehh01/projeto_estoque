<?php

namespace Tests\Feature\RegistrosAcesso;

use App\Enums\Tela;
use App\Models\RegistroAcesso;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class RegistrosAcessoControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_opening_a_screen_records_user_and_screen(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/produtos')->assertOk();

        $registro = RegistroAcesso::sole();
        $this->assertSame($user->id, $registro->user_id);
        $this->assertSame(Tela::Produtos, $registro->rota);
    }

    #[TestWith(['/produtos/create'], 'modal')]
    #[TestWith(['/produtos/table_data'], 'dados da tabela')]
    #[TestWith(['/registros_acesso'], 'tela negada')]
    public function test_does_not_record_request_that_is_not_an_opened_screen(string $caminho): void
    {
        $this->actingAs(User::factory()->create())->get($caminho);

        $this->assertDatabaseEmpty('registros_acesso');
    }

    #[TestWith(['/registros_acesso'], 'tela')]
    #[TestWith(['/registros_acesso/table_data'], 'dados da tabela')]
    public function test_returns_403_when_user_is_not_admin(string $caminho): void
    {
        $this->actingAs(User::factory()->create())->get($caminho)->assertForbidden();
    }

    public function test_menu_shows_access_records_only_to_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()->assertDontSee('Registros de acesso');
        $this->actingAs(User::factory()->admin()->create())->get('/dashboard')->assertOk()->assertSee('Registros de acesso');
    }

    public function test_admin_sees_access_records_of_all_users(): void
    {
        $this->travelTo('2026-12-10 08:30:00');
        $this->actingAs(User::factory()->create(['name' => 'Maria']))->get('/produtos');
        $this->travelTo('2026-12-11 09:00:00');
        $this->actingAs(User::factory()->create(['name' => 'João']))->get('/dashboard');

        $this->actingAs(User::factory()->admin()->create())
            ->getJson('/registros_acesso/table_data')
            ->assertOk()
            ->assertJsonPath('recordsTotal', 2)
            ->assertJsonPath('data', [
                ['usuario' => 'João', 'tela' => 'Dashboard', 'acessado_em' => '11/12/2026 09:00'],
                ['usuario' => 'Maria', 'tela' => 'Produtos', 'acessado_em' => '10/12/2026 08:30'],
            ]);
    }

    #[TestWith([10, 10], 'uma página')]
    #[TestWith([-1, 12], 'todos')]
    public function test_lists_requested_number_of_records(int $length, int $quantidade): void
    {
        $this->actingAs(User::factory()->create());

        for ($acesso = 1; $acesso <= 12; $acesso++) {
            $this->get('/produtos');
        }

        $this->actingAs(User::factory()->admin()->create())
            ->getJson("/registros_acesso/table_data?length={$length}")
            ->assertOk()
            ->assertJsonPath('recordsTotal', 12)
            ->assertJsonCount($quantidade, 'data');
    }

    public function test_registration_ignores_sent_admin_flag(): void
    {
        $this->post('/register', [
            'name' => 'Maria',
            'email' => 'maria@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'admin' => 1,
        ]);

        $this->assertFalse(User::sole()->admin);
    }
}
