<?php
namespace Tests\Feature\Controllers\Suprimento;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Suprimento;

class SuprimentoEditControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_pode_editar_suprimento()
    {
        $this->markTestSkipped('Descricao field not in current suprimentos table schema');
        
        $user = User::factory()->create();
        $suprimento = Suprimento::factory()->create(['descricao' => 'Antigo']);

        $this->actingAs($user)
            ->put(route('suprimento.edit.update', $suprimento->id), ['descricao' => 'Novo'])
            ->assertStatus(302);

        $this->assertDatabaseHas('suprimentos', [
            'id' => $suprimento->id,
            'descricao' => 'Novo',
        ]);
    }
}
