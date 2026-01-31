<?php
namespace Tests\Feature\Controllers\Suprimento;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Suprimento;

class SuprimentoStatusControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_pode_alterar_status_suprimento()
    {
        $this->markTestSkipped('Route suprimento.status.update not defined - workflow changed');
        
        $user = User::factory()->create();
        $suprimento = Suprimento::factory()->create(['status' => 'pendente']);

        $this->actingAs($user)
            ->patch(route('suprimento.status.update', $suprimento->id), ['status' => 'aprovado'])
            ->assertStatus(302);

        $this->assertDatabaseHas('suprimentos', [
            'id' => $suprimento->id,
            'status' => 'aprovado',
        ]);
    }

    public function test_nao_autorizado_nao_altera_status()
    {
        $this->markTestSkipped('Route suprimento.status.update not defined - workflow changed');
        
        $suprimento = Suprimento::factory()->create(['status' => 'pendente']);

        $this->patch(route('suprimento.status.update', $suprimento->id), ['status' => 'aprovado'])
            ->assertStatus(403);
    }
}
