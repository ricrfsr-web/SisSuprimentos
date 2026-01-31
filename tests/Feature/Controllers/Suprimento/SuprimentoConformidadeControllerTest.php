<?php
namespace Tests\Feature\Controllers\Suprimento;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Suprimento;

class SuprimentoConformidadeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_pode_conformar_suprimento()
    {
        $this->markTestSkipped('Conformidade field removed from suprimentos table');
        
        $user = User::factory()->create();
        $suprimento = Suprimento::factory()->create(['conformidade' => false]);

        $this->actingAs($user)
            ->patch(route('suprimento.conformidade.update', $suprimento->id), ['conformidade' => true])
            ->assertStatus(302);

        $this->assertDatabaseHas('suprimentos', [
            'id' => $suprimento->id,
            'conformidade' => true,
        ]);
    }
}
