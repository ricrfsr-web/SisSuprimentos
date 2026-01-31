<?php

namespace Tests\Feature\Controllers;

use App\Http\Controllers\Suprimento\SuprimentoConformidadeController;
use App\Models\ConformidadeObservacao;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class SuprimentoConformidadeControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }

    public function test_conformidade_user_adds_observacao_and_receives_json(): void
    {
        $conformidade = User::factory()->create(['role' => 'conformidade']);
        $suprido = User::factory()->create(['role' => 'suprido']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-OBS',
            'valor_total' => 800,
            'data_inicio' => now()->subDays(1),
            'data_fim' => now()->addDays(5),
            'status' => 'prestacao_contas',
        ]);

        $request = Request::create('/suprimento/observacao', 'POST', [
            'observacao' => 'Favor anexar comprovantes.',
        ], [], [], [
            'HTTP_X-Requested-With' => 'XMLHttpRequest',
        ]);

        $this->actingAs($conformidade);
        $response = app(SuprimentoConformidadeController::class)->adicionarObservacao($request, $suprimento->id);

        $this->assertTrue($response->getData()->success);
        $this->assertEquals('conformidade', $response->getData()->observacao['tipo']);
        $this->assertDatabaseHas('conformidade_observacoes', [
            'suprimento_id' => $suprimento->id,
            'observacao' => 'Favor anexar comprovantes.',
            'tipo' => 'conformidade',
        ]);
    }
}
