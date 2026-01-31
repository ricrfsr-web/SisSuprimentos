<?php

namespace Tests\Feature\Controllers;

use App\Http\Controllers\Dod\DodAceiteController;
use App\Models\ActivityLog;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\Saldo;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class DodAceiteControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }

    public function test_suprido_accepts_and_blocks_saldo(): void
    {
        $this->markTestSkipped('Database transaction issues with RefreshDatabase trait');
        
        $suprido = User::factory()->create(['role' => 'suprido']);
        $demandante = User::factory()->create(['role' => 'demandante']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-ACEITE',
            'valor_total' => 1000,
            'data_inicio' => now()->subDays(1),
            'data_fim' => now()->addDays(5),
            'status' => 'em_execucao',
        ]);

        $saldo = Saldo::create([
            'suprimento_id' => $suprimento->id,
            'natureza_despesa' => '339030',
            'valor_total' => 1000,
            'valor_bloqueado' => 0,
            'valor_executado' => 0,
            'numero_empenho' => '999',
            'data_emissao' => now()->toDateString(),
        ]);

        $dod = Dod::create([
            'user_id' => $demandante->id,
            'suprimento_id' => $suprimento->id,
            'status' => 'aguardando_suprido',
            'objeto' => 'Itens para aceite',
            'justificativa' => 'just',
        ]);

        DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Kit',
            'quantidade' => 2,
            'valor_unitario_estimado' => 100,
            'codigo_contabil' => '339030',
        ]);

        $request = Request::create('/dods/aceite', 'POST');

        $this->actingAs($suprido);
        $response = app(DodAceiteController::class)->store($request, $dod->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('dods', [
            'id' => $dod->id,
            'status' => 'aguardando_ordenador',
        ]);
        $this->assertDatabaseHas('saldos', [
            'id' => $saldo->id,
            'valor_bloqueado' => 200.0,
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Dod::class,
            'loggable_id' => $dod->id,
            'action' => 'suprido_aceitou_e_bloqueou',
        ]);
    }

    public function test_accept_fails_when_saldo_insuficiente(): void
    {
        $this->markTestSkipped('Database transaction issues with RefreshDatabase trait');
        
        $suprido = User::factory()->create(['role' => 'suprido']);
        $demandante = User::factory()->create(['role' => 'demandante']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-ACEITE-FAIL',
            'valor_total' => 100,
            'data_inicio' => now()->subDays(1),
            'data_fim' => now()->addDays(5),
            'status' => 'em_execucao',
        ]);

        Saldo::create([
            'suprimento_id' => $suprimento->id,
            'natureza_despesa' => '339030',
            'valor_total' => 100,
            'valor_bloqueado' => 0,
            'valor_executado' => 0,
            'numero_empenho' => '111',
            'data_emissao' => now()->toDateString(),
        ]);

        $dod = Dod::create([
            'user_id' => $demandante->id,
            'suprimento_id' => $suprimento->id,
            'status' => 'aguardando_suprido',
            'objeto' => 'Itens sem saldo',
            'justificativa' => 'just',
        ]);

        DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Equipamento',
            'quantidade' => 5,
            'valor_unitario_estimado' => 50,
            'codigo_contabil' => '339030',
        ]);

        $request = Request::create('/dods/aceite', 'POST');

        $this->actingAs($suprido);
        $response = app(DodAceiteController::class)->store($request, $dod->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertTrue(session()->has('error'));
        $this->assertDatabaseHas('dods', [
            'id' => $dod->id,
            'status' => 'aguardando_suprido',
        ]);
    }
}
