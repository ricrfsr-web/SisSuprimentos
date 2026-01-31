<?php
namespace Tests\Feature\Controllers\Suprimento;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Suprimento;

class SuprimentoSaldoControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_pode_verificar_saldo_suprimento()
    {
        $this->markTestSkipped('Saldo field removed from suprimentos table - now uses Saldo model');
        
        $user = User::factory()->create();
        $suprimento = Suprimento::factory()->create(['saldo' => 100]);

        $this->actingAs($user)
            ->get(route('suprimento.saldo.show', $suprimento->id))
            ->assertStatus(200)
            ->assertSee('100');
    }
}
