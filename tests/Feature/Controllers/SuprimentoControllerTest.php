<?php
namespace Tests\Feature\Controllers;
use App\Http\Controllers\Suprimento\SuprimentoController;
use App\Models\ActivityLog;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;
class SuprimentoControllerTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }
    public function test_suprido_can_create_suprimento() {
        $suprido = User::factory()->create(['role' => 'suprido']);
        $this->actingAs($suprido);
        $request = Request::create('/suprimentos', 'POST', [
            'proponente_nome' => 'Fulano',
            'proponente_cargo' => 'Cargo',
            'suprido_nome' => 'Beltrano',
            'suprido_cargo' => 'Cargo2',
            'valor_material' => 100,
            'valor_servicos' => 200,
            'valor_transporte' => 300,
            'prazo_dias' => 60,
            'justificativa_prazo' => '',
        ]);
        $response = app(SuprimentoController::class)->store($request);
        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('suprimentos', ['proponente_nome' => 'Fulano', 'valor_total' => 600]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'suprimento_solicitado']);
    }
    public function test_suprido_can_view_suprimento() {
        $suprido = User::factory()->create(['role' => 'suprido']);
        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'proponente_nome' => 'Fulano',
            'proponente_cargo' => 'Cargo',
            'suprido_nome' => 'Beltrano',
            'suprido_cargo' => 'Cargo2',
            'valor_total' => 600,
            'prazo_dias' => 60,
            'status' => 'novo',
        ]);
        $this->actingAs($suprido);
        $request = Request::create('/suprimentos/'.$suprimento->id, 'GET');
        $response = app(SuprimentoController::class)->show($suprimento->id);
        $this->assertEquals(200, $response->getStatusCode());
    }
}
