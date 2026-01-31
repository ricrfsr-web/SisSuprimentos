<?php
namespace Tests\Feature\Controllers;
use App\Http\Controllers\Dod\DodController;
use App\Models\ActivityLog;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\Saldo;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;
class DodControllerTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }
    public function test_demandante_can_create_dod() {
        $demandante = User::factory()->create(['role' => 'demandante']);
        $this->actingAs($demandante);
        $request = Request::create('/dods', 'POST', [
            'objeto' => 'Novo DOD',
            'justificativa' => 'Motivo válido',
            'items' => [
                ['descricao' => 'Item 1', 'quantidade' => 2, 'valor_estimado' => 100, 'precos' => [
                    ['cnpj' => '123', 'nome_fornecedor' => 'Fornecedor', 'preco' => 100],
                    ['cnpj' => '456', 'nome_fornecedor' => 'Fornecedor2', 'preco' => 110],
                    ['cnpj' => '789', 'nome_fornecedor' => 'Fornecedor3', 'preco' => 120],
                ], 'justificativa_precos' => ''],
            ],
        ]);
        $response = app(DodController::class)->store($request);
        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('dods', ['objeto' => 'Novo DOD']);
        $this->assertDatabaseHas('activity_logs', ['action' => 'dod_criado']);
    }
    public function test_demandante_can_update_dod() {
        $demandante = User::factory()->create(['role' => 'demandante']);
        $this->actingAs($demandante);
        $dod = Dod::create([
            'user_id' => $demandante->id,
            'objeto' => 'DOD Antigo',
            'justificativa' => 'Justificativa',
            'status' => 'retorno_demandante',
        ]);
        $item = DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Item Antigo',
            'quantidade' => 1,
            'valor_unitario_estimado' => 50,
        ]);
        $request = Request::create('/dods/'.$dod->id, 'PUT', [
            'objeto' => 'DOD Editado',
            'justificativa' => 'Nova justificativa',
            'items' => [
                $item->id => ['descricao' => 'Item Editado', 'quantidade' => 2, 'valor_unitario' => 60],
            ],
        ]);
        $response = app(DodController::class)->update($request, $dod->id);
        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('dods', ['id' => $dod->id, 'objeto' => 'DOD Editado']);
        $this->assertDatabaseHas('dod_items', ['dod_id' => $dod->id, 'descricao' => 'Item Editado']);
        $this->assertDatabaseHas('activity_logs', ['action' => 'dod_reenviado_pelo_demandante']);
    }
    public function test_gestor_can_cancel_dod() {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $demandante = User::factory()->create(['role' => 'demandante']);
        $dod = Dod::create([
            'user_id' => $demandante->id,
            'objeto' => 'DOD Cancelável',
            'justificativa' => 'Justificativa',
            'status' => 'retorno_demandante',
        ]);
        $this->actingAs($gestor);
        $request = Request::create('/dods/'.$dod->id.'/correcao', 'POST', [
            'acao' => 'cancelar',
        ]);
        $response = app(DodController::class)->updateCorrecao($request, $dod->id);
        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('dods', ['id' => $dod->id, 'status' => 'cancelado']);
    }
}
