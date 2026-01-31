<?php

namespace Tests\Feature\Controllers;

use App\Http\Controllers\Prestacao\PrestacaoAprovacaoController;
use App\Models\ActivityLog;
use App\Models\PrestacaoContas;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class PrestacaoAprovacaoControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }

    public function test_ordenador_can_approve_prestacao(): void
    {
        $ordenador = User::factory()->create(['role' => 'ordenador']);
        $suprido = User::factory()->create(['role' => 'suprido']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-APP',
            'valor_total' => 2000,
            'data_inicio' => now()->subDays(2),
            'data_fim' => now()->addDays(10),
            'status' => 'prestacao_contas',
        ]);

        $prestacao = PrestacaoContas::create([
            'suprimento_id' => $suprimento->id,
            'valor_total' => 1500,
            'status' => 'aguardando_conformidade',
        ]);

        $request = Request::create('/prestacao/approve', 'POST', [
            'acao' => 'aprovar',
        ]);

        $this->actingAs($ordenador);
        $response = app(PrestacaoAprovacaoController::class)->storeOrdenadorApproval($request, $prestacao->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('prestacao_contas', [
            'id' => $prestacao->id,
            'status' => 'finalizada',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => PrestacaoContas::class,
            'loggable_id' => $prestacao->id,
            'action' => 'prestacao_aprovada_ordenador',
        ]);
    }

    public function test_ordenador_rejection_requires_observation_and_sets_status(): void
    {
        $ordenador = User::factory()->create(['role' => 'ordenador']);
        $suprido = User::factory()->create(['role' => 'suprido']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-REJ',
            'valor_total' => 2000,
            'data_inicio' => now()->subDays(2),
            'data_fim' => now()->addDays(10),
            'status' => 'prestacao_contas',
        ]);

        $prestacao = PrestacaoContas::create([
            'suprimento_id' => $suprimento->id,
            'valor_total' => 1500,
            'status' => 'aguardando_conformidade',
        ]);

        $request = Request::create('/prestacao/reject', 'POST', [
            'acao' => 'rejeitar',
            'observacao' => 'Documentos incompletos',
        ]);

        $this->actingAs($ordenador);
        $response = app(PrestacaoAprovacaoController::class)->storeOrdenadorApproval($request, $prestacao->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('prestacao_contas', [
            'id' => $prestacao->id,
            'status' => 'retorno_conformidade',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => PrestacaoContas::class,
            'loggable_id' => $prestacao->id,
            'action' => 'prestacao_rejeitada_ordenador',
        ]);
    }
}
