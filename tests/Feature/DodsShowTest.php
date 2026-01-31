<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Dod;

class DodsShowTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--force' => true]);
    }

    public function test_dods_index_page_loads_for_gestor()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $this->actingAs($gestor);

        $dod = Dod::factory()->create(['user_id' => $gestor->id, 'status' => 'em_analise']);

        $response = $this->get(route('dods.index'));
        $response->assertStatus(200);
        $response->assertSee('Meus Pedidos (DOD)');
    }

    public function test_show_page_does_not_error()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $this->actingAs($gestor);

        $dod = Dod::factory()->create(['user_id' => $gestor->id]);

        $resp = $this->get(route('dods.show', $dod->id));
        $resp->assertStatus(200);
        $resp->assertSee('Justificativa');
    }
}
