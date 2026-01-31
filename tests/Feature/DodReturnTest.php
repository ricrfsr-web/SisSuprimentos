<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Dod;
use App\Models\DodItem;

class DodReturnTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--seed' => true]);
    }

    public function test_gestor_can_return_dod_to_demandante_with_observation()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $demandante = User::factory()->create(['role' => 'demandante']);

        $dod = Dod::create([
            'user_id' => $demandante->id,
            'suprimento_id' => null,
            'status' => 'em_analise',
            'objeto' => 'Teste retorno',
            'justificativa' => 'Justificativa'
        ]);

        $request = \Illuminate\Http\Request::create(route('dods.returnToDemandante', $dod->id), 'POST', ['observacao' => 'Falta informações']);
        $this->actingAs($gestor);
        $resp = app(\App\Http\Controllers\DodController::class)->returnToDemandante($request, $dod->id);
        $this->assertEquals(302, $resp->getStatusCode());
        $this->assertDatabaseHas('dod_returns', ['dod_id' => $dod->id, 'observacao' => 'Falta informações']);
        $this->assertDatabaseHas('activity_logs', ['loggable_type' => Dod::class, 'loggable_id' => $dod->id, 'action' => 'dod_returned_to_demandante']);
        $this->assertDatabaseHas('dods', ['id' => $dod->id, 'status' => 'retorno_demandante']);
        $this->assertDatabaseHas('dod_returns', ['dod_id' => $dod->id, 'from_role' => $gestor->role, 'to_role' => 'demandante']);
    }

    public function test_suprido_can_return_dod_to_dicom_with_observation()
    {
        $suprido = User::factory()->create(['role' => 'suprido']);
        $gestor = User::factory()->create(['role' => 'gestor']);

        // create a suprimento owned by the suprido and link to the DOD
        $suprimento = \App\Models\Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-TEST',
            'valor_total' => 10000,
            'data_inicio' => now()->subDays(10),
            'data_fim' => now()->addDays(10),
            'status' => 'ativo',
        ]);
        $dod = Dod::create([
            'user_id' =>  $suprido->id,
            'suprimento_id' => $suprimento->id,
            'status' => 'aguardando_suprido',
            'objeto' => 'Test retornos suprido',
            'justificativa' => 'just'
        ]);

        $request = \Illuminate\Http\Request::create(route('dods.returnToDicom', $dod->id), 'POST', ['observacao' => 'Erro na classificação']);
        $this->actingAs($suprido);
        $resp = app(\App\Http\Controllers\DodController::class)->returnToDicom($request, $dod->id);
        $this->assertEquals(302, $resp->getStatusCode());
        $this->assertDatabaseHas('dod_returns', ['dod_id' => $dod->id, 'observacao' => 'Erro na classificação']);
        $this->assertDatabaseHas('activity_logs', ['loggable_type' => Dod::class, 'loggable_id' => $dod->id, 'action' => 'dod_returned_to_dicom']);
        $this->assertDatabaseHas('dods', ['id' => $dod->id, 'status' => 'retorno_dicom']);
        $this->assertDatabaseHas('dod_returns', ['dod_id' => $dod->id, 'from_role' => $suprido->role, 'to_role' => 'dicom']);
    }

    public function test_demandante_must_provide_observation_to_reopen()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $demandante = User::factory()->create(['role' => 'demandante']);
        $dod = Dod::create([
            'user_id' => $demandante->id,
            'suprimento_id' => null,
            'status' => 'retorno_demandante',
            'objeto' => 'Teste',
            'justificativa' => 'just'
        ]);

        $request = \Illuminate\Http\Request::create(route('dods.update', $dod->id), 'PUT', [
            'objeto' => 'Teste edit',
            'justificativa' => 'Editar',
            'items' => [], // invalid
        ]);
        $this->actingAs($demandante);
        try {
            $resp = app(\App\Http\Controllers\DodController::class)->update($request, $dod->id);
            $this->fail('ValidationException was not thrown');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->assertTrue(true);
        }
    }
}
