<?php

namespace Tests\Feature\Controllers;

use App\Http\Controllers\Suprimento\SuprimentoStatusController;
use App\Models\ActivityLog;
use App\Models\ConformidadeChecklist;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class SuprimentoStatusControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }

    public function test_conformidade_can_move_suprimento_to_prestacao(): void
    {
        $conformidade = User::factory()->create(['role' => 'conformidade']);
        $suprido = User::factory()->create(['role' => 'suprido']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-STATUS',
            'valor_total' => 1000,
            'data_inicio' => now()->subDays(5),
            'data_fim' => now()->addDays(5),
            'status' => 'em_execucao',
        ]);

        $request = Request::create('/suprimento/status', 'POST', [
            'status' => 'prestacao_contas',
        ]);

        $this->actingAs($conformidade);
        $response = app(SuprimentoStatusController::class)->alterarStatusWorkflow($request, $suprimento->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('suprimentos', [
            'id' => $suprimento->id,
            'status' => 'prestacao_contas',
        ]);
        $this->assertDatabaseHas('conformidade_checklists', [
            'suprimento_id' => $suprimento->id,
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Suprimento::class,
            'loggable_id' => $suprimento->id,
            'action' => 'status_workflow_alterado',
        ]);
    }

    public function test_non_conformidade_cannot_change_workflow_status(): void
    {
        $suprido = User::factory()->create(['role' => 'suprido']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-STATUS-2',
            'valor_total' => 1000,
            'data_inicio' => now()->subDays(5),
            'data_fim' => now()->addDays(5),
            'status' => 'em_execucao',
        ]);

        $request = Request::create('/suprimento/status', 'POST', [
            'status' => 'prestacao_contas',
        ]);

        $this->actingAs($suprido);
        $this->expectException(HttpException::class);
        app(SuprimentoStatusController::class)->alterarStatusWorkflow($request, $suprimento->id);
    }
}
