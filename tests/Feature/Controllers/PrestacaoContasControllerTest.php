<?php
namespace Tests\Feature\Controllers;
use App\Http\Controllers\Prestacao\PrestacaoContasController;
use App\Models\PrestacaoContas;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;
class PrestacaoContasControllerTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }
    public function test_suprido_can_create_prestacao() {
        $suprido = User::factory()->create(['role' => 'suprido']);
        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'proponente_nome' => 'Fulano',
            'proponente_cargo' => 'Cargo',
            'suprido_nome' => 'Beltrano',
            'suprido_cargo' => 'Cargo2',
            'valor_total' => 600,
            'prazo_dias' => 60,
            'status' => 'prestacao_contas',
        ]);
        $this->actingAs($suprido);
        $request = Request::create('/prestacao', 'POST', [
            'suprimento_id' => $suprimento->id,
            'valor_total' => 600,
        ]);
        $response = app(PrestacaoContasController::class)->store($request);
        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('prestacao_contas', ['suprimento_id' => $suprimento->id, 'valor_total' => 600]);
    }
}
