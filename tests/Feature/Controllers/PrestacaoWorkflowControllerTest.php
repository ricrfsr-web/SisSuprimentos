<?php

namespace Tests\Feature\Controllers;

use App\Http\Controllers\Prestacao\PrestacaoWorkflowController;
use App\Models\ActivityLog;
use App\Models\PrestacaoContas;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class PrestacaoWorkflowControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }

    public function test_suprido_can_send_prestacao_to_conformidade(): void
    {
        $suprido = User::factory()->create(['role' => 'suprido']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-001',
            'valor_total' => 1000,
            'data_inicio' => now()->subDays(10),
            'data_fim' => now()->addDays(10),
            'status' => 'prestacao_contas',
        ]);

        $prestacao = PrestacaoContas::create([
            'suprimento_id' => $suprimento->id,
            'valor_total' => 0,
            'status' => 'rascunho',
        ]);

        $request = Request::create('/prestacao/send', 'POST');

        $this->actingAs($suprido);
        $response = app(PrestacaoWorkflowController::class)->enviarParaConformidade($request, $prestacao->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('prestacao_contas', [
            'id' => $prestacao->id,
            'status' => 'aguardando_conformidade',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => PrestacaoContas::class,
            'loggable_id' => $prestacao->id,
            'action' => 'prestacao_enviada_conformidade',
        ]);
    }

    public function test_non_owner_cannot_send_prestacao(): void
    {
        $owner = User::factory()->create(['role' => 'suprido']);
        $intruder = User::factory()->create(['role' => 'suprido']);

        $suprimento = Suprimento::create([
            'user_id' => $owner->id,
            'processo_mae' => 'PROC-002',
            'valor_total' => 500,
            'data_inicio' => now()->subDays(5),
            'data_fim' => now()->addDays(5),
            'status' => 'prestacao_contas',
        ]);

        $prestacao = PrestacaoContas::create([
            'suprimento_id' => $suprimento->id,
            'valor_total' => 0,
            'status' => 'rascunho',
        ]);

        $request = Request::create('/prestacao/send', 'POST');

        $this->actingAs($intruder);
        $this->expectException(HttpException::class);
        app(PrestacaoWorkflowController::class)->enviarParaConformidade($request, $prestacao->id);
    }
}
