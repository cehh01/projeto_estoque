<?php

namespace Tests\Feature\Feedbacks;

use App\Enums\TipoFeedback;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FeedbacksControllerTest extends TestCase
{
    use RefreshDatabase;

    private const ISSUES_URL = 'https://api.github.com/repos/dono/repositorio/issues';

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        config(['services.github.token' => 'token-de-teste', 'services.github.repositorio' => 'dono/repositorio']);
    }

    public function test_problem_creates_github_issue_without_user_data_or_active_markup(): void
    {
        Http::fake([self::ISSUES_URL => Http::response([], 201)]);
        $user = User::factory()->create(['name' => 'Maria Souza', 'email' => 'maria@example.com']);

        $this->actingAs($user)
            ->postJson('/feedbacks', ['tipo' => TipoFeedback::Problema->value, 'mensagem' => 'Erro </pre> ao salvar @fulano'])
            ->assertSuccessful();

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'Bearer token-de-teste')
            && $request['labels'] === ['bug']
            && str_starts_with($request['title'], '[Enviado por usuário] Problema: ')
            && str_contains($request['body'], "<pre>\nErro &lt;/pre&gt; ao salvar @fulano\n</pre>")
            && ! str_contains($request->body(), 'Maria')
            && ! str_contains($request->body(), 'maria@example.com'));
    }

    public function test_compliment_is_saved_without_creating_github_issue(): void
    {
        Http::fake([self::ISSUES_URL => Http::response([], 201)]);

        $this->actingAs(User::factory()->create())
            ->postJson('/feedbacks', ['tipo' => TipoFeedback::Elogio->value, 'mensagem' => 'Muito bom'])
            ->assertSuccessful();

        $this->assertDatabaseHas('feedbacks', ['mensagem' => 'Muito bom']);
        Http::assertNothingSent();
    }

    public function test_feedback_is_kept_when_github_is_unavailable(): void
    {
        Http::fake([self::ISSUES_URL => Http::failedConnection()]);

        $this->actingAs(User::factory()->create())
            ->postJson('/feedbacks', ['tipo' => TipoFeedback::Sugestao->value, 'mensagem' => 'Modo escuro'])
            ->assertSuccessful();

        $this->assertDatabaseHas('feedbacks', ['mensagem' => 'Modo escuro']);
    }

    public function test_returns_429_after_five_feedbacks_in_one_minute(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (range(1, 5) as $numero) {
            $this->postJson('/feedbacks', [])->assertUnprocessable();
        }

        $this->postJson('/feedbacks', [])->assertTooManyRequests();
    }
}
