<?php
namespace Tests\Feature\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_gestor_acessa_dashboard()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);

        $this->actingAs($gestor)
            ->withSession(['selected_profile' => 'gestor'])
            ->get(route('dashboard.gestor'))
            ->assertStatus(200);
    }

    public function test_suprido_nao_tem_acesso_dashboard_gestor()
    {
        $suprido = User::factory()->create(['role' => 'suprido']);

        $this->actingAs($suprido)
            ->withSession(['selected_profile' => 'suprido'])
            ->get(route('dashboard.gestor'))
            ->assertStatus(403);
    }

    public function test_dashboard_publico_responde()
    {
        $this->get(route('dashboard.public'))
            ->assertStatus(200);
    }
}
