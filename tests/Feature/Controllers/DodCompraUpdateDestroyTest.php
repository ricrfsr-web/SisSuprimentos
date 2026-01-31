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

class DodCompraUpdateDestroyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }

    public function test_suprido_updates_purchase_and_saldo(): void
    {
        $suprido = User::factory()->create(['role' => 'suprido']);
        $demandante = User::factory()->create(['role' => 'demandante']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-UPDCOMP',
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
            'valor_executado' => 180,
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

        $compra = Compra::create([
            'dod_item_id' => $item->id,
            'quantidade_comprada' => 2,
            'fornecedor_cnpj' => '12345678000190',
            'fornecedor_nome' => 'Fornecedor X',
            'data_compra' => now()->toDateString(),
            'valor_real' => 180,
            'nf_numero' => 'NF123',
            'atestado' => false,
        ]);

        $request = Request::create('/dods/compra/update', 'PUT', [
            'quantidade_comprada' => 3,
            'fornecedor_nome' => 'Fornecedor X',
            'fornecedor_cnpj' => '12345678000190',
            'data_compra' => now()->toDateString(),
            'valor_real' => 270,
            'nf_numero' => 'NF123',
        ]);

        $this->actingAs($suprido);
        $response = app(DodCompraController::class)->update($request, $compra->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('compras', [
            'id' => $compra->id,
            'quantidade_comprada' => 3,
            'valor_real' => 270,
        ]);
        $this->assertDatabaseHas('saldos', [
            'id' => $saldo->id,
            'valor_executado' => 270.0,
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Compra::class,
            'loggable_id' => $compra->id,
            'action' => 'compra_editada',
        ]);
    }

    public function test_suprido_deletes_purchase_and_reverts_saldo(): void
    {
        $suprido = User::factory()->create(['role' => 'suprido']);
        $demandante = User::factory()->create(['role' => 'demandante']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-DELCOMP',
            'valor_total' => 2000,
            'data_inicio' => now()->subDays(1),
            'data_fim' => now()->addDays(5),
            'status' => 'em_execucao',
        ]);

        $saldo = Saldo::create([
            'suprimento_id' => $suprimento->id,
            'natureza_despesa' => '339030',
            'valor_total' => 2000,
            'valor_bloqueado' => 300,
            'valor_executado' => 90,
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

        $compra = Compra::create([
            'dod_item_id' => $item->id,
            'quantidade_comprada' => 1,
            'fornecedor_cnpj' => '98765432000100',
            'fornecedor_nome' => 'Fornecedor Y',
            'data_compra' => now()->toDateString(),
            'valor_real' => 90,
            'nf_numero' => 'NF999',
            'atestado' => false,
        ]);

        $request = Request::create('/dods/compra/delete', 'DELETE');

        $this->actingAs($suprido);
        $response = app(DodCompraController::class)->destroy($compra->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseMissing('compras', [
            'id' => $compra->id,
        ]);
        $this->assertDatabaseHas('saldos', [
            'id' => $saldo->id,
            'valor_executado' => 0.0,
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Compra::class,
            'loggable_id' => $compra->id,
            'action' => 'compra_excluida',
        ]);
    }
}
