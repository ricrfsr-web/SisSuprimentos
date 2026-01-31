<?php

namespace Tests\Feature\Controllers;

use App\Http\Controllers\Dod\DodReturnController;
use App\Models\ActivityLog;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\DodReturn;
use App\Models\Saldo;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class DodReturnControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }

    public function test_gestor_returns_dod_to_demandante(): void
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $demandante = User::factory()->create(['role' => 'demandante']);

        $dod = Dod::create([
            'user_id' => $demandante->id,
            'suprimento_id' => null,
            'status' => 'em_analise',
            'objeto' => 'Processo X',
            'justificativa' => 'Inicial',
        ]);

        $request = Request::create('/dods/return/demandante', 'POST', [
            'observacao' => 'Faltam documentos',
        ]);

        $this->actingAs($gestor);
        $response = app(DodReturnController::class)->toDemandante($request, $dod->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('dods', [
            'id' => $dod->id,
            'status' => 'retorno_demandante',
        ]);
        $this->assertDatabaseHas('dod_returns', [
            'dod_id' => $dod->id,
            'to_role' => 'demandante',
            'observacao' => 'Faltam documentos',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Dod::class,
            'loggable_id' => $dod->id,
            'action' => 'dod_returned_to_demandante',
        ]);
    }

    public function test_suprido_returns_dod_to_gestor_and_unlocks_saldo(): void
    {
        $suprido = User::factory()->create(['role' => 'suprido']);
        $demandante = User::factory()->create(['role' => 'demandante']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-DEVOL',
            'valor_total' => 1000,
            'data_inicio' => now()->subDays(1),
            'data_fim' => now()->addDays(5),
            'status' => 'em_execucao',
        ]);

        $saldo = Saldo::create([
            'suprimento_id' => $suprimento->id,
            'natureza_despesa' => '339030',
            'valor_total' => 1000,
            'valor_bloqueado' => 200,
            'valor_executado' => 0,
            'numero_empenho' => '777',
            'data_emissao' => now()->toDateString(),
        ]);

        $dod = Dod::create([
            'user_id' => $demandante->id,
            'suprimento_id' => $suprimento->id,
            'status' => 'aprovado_para_compra',
            'objeto' => 'Itens devolvidos',
            'justificativa' => 'just',
        ]);

        DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Mouse',
            'quantidade' => 2,
            'valor_unitario_estimado' => 100,
            'codigo_contabil' => '339030',
        ]);

        $request = Request::create('/dods/return/gestor', 'POST', [
            'justificativa' => 'Saldo deve ser liberado',
        ]);

        $this->actingAs($suprido);
        $response = app(DodReturnController::class)->toGestor($request, $dod->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('dods', [
            'id' => $dod->id,
            'status' => 'retorno_dicom',
        ]);
        $this->assertDatabaseHas('dod_returns', [
            'dod_id' => $dod->id,
            'to_role' => 'gestor',
        ]);
        $this->assertDatabaseHas('saldos', [
            'id' => $saldo->id,
            'valor_bloqueado' => 0,
        ]);
    }
}
