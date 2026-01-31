<?php

namespace Tests\Feature\Controllers;

use App\Http\Controllers\Dod\DodCompraController;
use App\Models\ActivityLog;
use App\Models\Compra;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\Saldo;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class DodCompraControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }

    public function test_suprido_registers_purchase_and_updates_saldo(): void
    {
        $suprido = User::factory()->create(['role' => 'suprido']);
        $demandante = User::factory()->create(['role' => 'demandante']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-COMPRA',
            'valor_total' => 2000,
            'data_inicio' => now()->subDays(1),
            'data_fim' => now()->addDays(5),
            'status' => 'em_execucao',
        ]);

        $saldo = Saldo::create([
            'suprimento_id' => $suprimento->id,
            'natureza_despesa' => '339030',
            'valor_total' => 2000,
            'valor_bloqueado' => 500,
            'valor_executado' => 0,
            'numero_empenho' => '555',
            'data_emissao' => now()->toDateString(),
        ]);

        $dod = Dod::create([
            'user_id' => $demandante->id,
            'suprimento_id' => $suprimento->id,
            'status' => 'aprovado_para_compra',
            'objeto' => 'Equipamentos',
            'justificativa' => 'just',
        ]);

        $item = DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Teclado',
            'quantidade' => 5,
            'valor_unitario_estimado' => 100,
            'codigo_contabil' => '339030',
        ]);

        $request = Request::create('/dods/compra', 'POST', [
            'dod_item_id' => $item->id,
            'quantidade_comprada' => 2,
            'nf_numero' => 'NF123',
            'data_compra' => now()->toDateString(),
            'fornecedor_nome' => 'Fornecedor X',
            'fornecedor_cnpj' => '12345678000190',
            'valor_real' => 180,
        ]);

        $this->actingAs($suprido);
        $response = app(DodCompraController::class)->store($request, $dod->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('compras', [
            'dod_item_id' => $item->id,
            'nf_numero' => 'NF123',
            'valor_real' => 180,
        ]);
        $this->assertDatabaseHas('saldos', [
            'id' => $saldo->id,
            'valor_bloqueado' => 300.0,
            'valor_executado' => 180.0,
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Compra::class,
            'action' => 'compra_criada',
        ]);
    }

    public function test_non_owner_cannot_register_purchase(): void
    {
        $suprido = User::factory()->create(['role' => 'suprido']);
        $intruder = User::factory()->create(['role' => 'suprido']);
        $demandante = User::factory()->create(['role' => 'demandante']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-COMPRA-2',
            'valor_total' => 1000,
            'data_inicio' => now()->subDays(1),
            'data_fim' => now()->addDays(5),
            'status' => 'em_execucao',
        ]);

        Saldo::create([
            'suprimento_id' => $suprimento->id,
            'natureza_despesa' => '339030',
            'valor_total' => 1000,
            'valor_bloqueado' => 300,
            'valor_executado' => 0,
            'numero_empenho' => '888',
            'data_emissao' => now()->toDateString(),
        ]);

        $dod = Dod::create([
            'user_id' => $demandante->id,
            'suprimento_id' => $suprimento->id,
            'status' => 'aprovado_para_compra',
            'objeto' => 'Itens',
            'justificativa' => 'just',
        ]);

        $item = DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Cabo',
            'quantidade' => 3,
            'valor_unitario_estimado' => 100,
            'codigo_contabil' => '339030',
        ]);

        $request = Request::create('/dods/compra', 'POST', [
            'dod_item_id' => $item->id,
            'quantidade_comprada' => 1,
            'nf_numero' => 'NF999',
            'data_compra' => now()->toDateString(),
            'fornecedor_nome' => 'Fornecedor Y',
            'fornecedor_cnpj' => '98765432000100',
            'valor_real' => 90,
        ]);

        $this->actingAs($intruder);
        $response = app(DodCompraController::class)->store($request, $dod->id);

        $this->assertEquals(403, $response->getStatusCode());
        $this->assertDatabaseMissing('compras', [
            'nf_numero' => 'NF999',
        ]);
    }
}
