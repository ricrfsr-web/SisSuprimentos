<?php

namespace Tests\Feature\Controllers;

use App\Http\Controllers\Dod\DodOrdenadorController;
use App\Models\ActivityLog;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\Saldo;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class DodOrdenadorControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }

    public function test_ordenador_approves_dod_and_sets_status(): void
    {
        $ordenador = User::factory()->create(['role' => 'ordenador']);
        $demandante = User::factory()->create(['role' => 'demandante']);
        $suprido = User::factory()->create(['role' => 'suprido']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-OD-APP',
            'valor_total' => 1000,
            'data_inicio' => now()->subDays(1),
            'data_fim' => now()->addDays(5),
            'status' => 'em_execucao',
        ]);

        $saldo = Saldo::create([
            'suprimento_id' => $suprimento->id,
            'natureza_despesa' => '339030',
            'valor_total' => 1000,
            'valor_bloqueado' => 500,
            'valor_executado' => 0,
            'numero_empenho' => '123',
            'data_emissao' => now()->toDateString(),
        ]);

        $dod = Dod::create([
            'user_id' => $demandante->id,
            'suprimento_id' => $suprimento->id,
            'status' => 'aguardando_ordenador',
            'objeto' => 'Compra de materiais',
            'justificativa' => 'Necessário para operação',
        ]);

        DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Canetas',
            'quantidade' => 5,
            'valor_unitario_estimado' => 100,
            'codigo_contabil' => '339030',
        ]);

        $request = Request::create('/dods/ordenador', 'POST', [
            'acao' => 'aprovar',
        ]);

        $this->actingAs($ordenador);
        $response = app(DodOrdenadorController::class)->store($request, $dod->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('dods', [
            'id' => $dod->id,
            'status' => 'aprovado_para_compra',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Dod::class,
            'loggable_id' => $dod->id,
            'action' => 'ordenador_aprovou',
        ]);
    }

    public function test_ordenador_rejects_dod_and_estorna_saldo(): void
    {
        $ordenador = User::factory()->create(['role' => 'ordenador']);
        $demandante = User::factory()->create(['role' => 'demandante']);
        $suprido = User::factory()->create(['role' => 'suprido']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-OD-REJ',
            'valor_total' => 1000,
            'data_inicio' => now()->subDays(1),
            'data_fim' => now()->addDays(5),
            'status' => 'em_execucao',
        ]);

        $saldo = Saldo::create([
            'suprimento_id' => $suprimento->id,
            'natureza_despesa' => '339030',
            'valor_total' => 1000,
            'valor_bloqueado' => 500,
            'valor_executado' => 0,
            'numero_empenho' => '456',
            'data_emissao' => now()->toDateString(),
        ]);

        $dod = Dod::create([
            'user_id' => $demandante->id,
            'suprimento_id' => $suprimento->id,
            'status' => 'aguardando_ordenador',
            'objeto' => 'Compra rejeitada',
            'justificativa' => 'justificativa',
        ]);

        $item = DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Papel A4',
            'quantidade' => 5,
            'valor_unitario_estimado' => 50,
            'codigo_contabil' => '339030',
        ]);

        $request = Request::create('/dods/ordenador', 'POST', [
            'acao' => 'rejeitar',
            'motivo_rejeicao' => 'Documentação incompleta',
        ]);

        $this->actingAs($ordenador);
        $response = app(DodOrdenadorController::class)->store($request, $dod->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('dods', [
            'id' => $dod->id,
            'status' => 'rejeitado_ordenador',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Dod::class,
            'loggable_id' => $dod->id,
            'action' => 'ordenador_rejeitou',
        ]);

        $this->assertDatabaseHas('saldos', [
            'id' => $saldo->id,
            'valor_bloqueado' => 500 - ($item->quantidade * $item->valor_unitario_estimado),
        ]);
    }
}
