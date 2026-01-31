<?php
namespace Tests\Feature\Controllers;

use App\Models\ActivityLog;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DodAnaliseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_gestor_pode_acessar_formulario_de_analise()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $dod = Dod::factory()->create();
        DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Item A',
            'quantidade' => 1,
            'valor_unitario_estimado' => 10,
            'codigo_contabil' => '339030',
        ]);

        $this->actingAs($gestor)
            ->withSession(['selected_profile' => 'gestor'])
            ->get(route('dods.analise', $dod->id))
            ->assertStatus(200);
    }

    public function test_demandante_nao_pode_acessar_formulario_de_analise()
    {
        $demandante = User::factory()->create(['role' => 'demandante']);
        $dod = Dod::factory()->create(['user_id' => $demandante->id]);

        $this->actingAs($demandante)
            ->get(route('dods.analise', $dod->id))
            ->assertStatus(403);
    }

    public function test_gestor_atualiza_analise_vincula_suprimento_e_itens()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $suprido = User::factory()->create(['role' => 'suprido']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-1',
            'valor_total' => 1000,
            'status' => 'em_execucao',
            'data_inicio' => Carbon::now()->subDay()->toDateString(),
            'data_fim' => Carbon::now()->addDays(5)->toDateString(),
        ]);

        $dod = Dod::factory()->create(['status' => 'em_analise']);
        $item = DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Item antigo',
            'quantidade' => 1,
            'valor_unitario_estimado' => 10,
            'codigo_contabil' => '339030',
        ]);

        $payload = [
            'suprimento_id' => $suprimento->id,
            'itens' => [
                $item->id => [
                    'descricao' => 'Item novo',
                    'quantidade' => 2,
                    'valor_unitario_estimado' => 50,
                    'codigo_contabil' => '3390.30',
                    'subelemento' => null,
                    'subelemento_descricao' => null,
                ],
            ],
        ];

        $this->actingAs($gestor)
            ->withSession(['selected_profile' => 'gestor'])
            ->put(route('dods.updateAnalise', $dod->id), $payload)
            ->assertRedirect(route('dods.index'));

        $this->assertDatabaseHas('dods', [
            'id' => $dod->id,
            'suprimento_id' => $suprimento->id,
            'status' => 'aguardando_suprido',
        ]);

        $this->assertDatabaseHas('dod_items', [
            'id' => $item->id,
            'descricao' => 'Item novo',
            'quantidade' => 2,
            'valor_unitario_estimado' => 50,
            'codigo_contabil' => '339030',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Dod::class,
            'loggable_id' => $dod->id,
            'action' => 'dod_analisado_vinculado_suprimento',
        ]);
    }

    public function test_falha_quando_suprimento_nao_esta_em_execucao()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $suprido = User::factory()->create(['role' => 'suprido']);

        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-2',
            'valor_total' => 1000,
            'status' => 'ativo',
            'data_inicio' => Carbon::now()->addDays(1)->toDateString(),
            'data_fim' => Carbon::now()->addDays(10)->toDateString(),
        ]);

        $dod = Dod::factory()->create(['status' => 'em_analise']);
        $item = DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Item',
            'quantidade' => 1,
            'valor_unitario_estimado' => 10,
            'codigo_contabil' => '339030',
        ]);

        $response = $this->actingAs($gestor)
            ->withSession(['selected_profile' => 'gestor'])
            ->put(route('dods.updateAnalise', $dod->id), [
                'suprimento_id' => $suprimento->id,
                'itens' => [
                    $item->id => [
                        'descricao' => 'Item',
                        'quantidade' => 1,
                        'valor_unitario_estimado' => 10,
                        'codigo_contabil' => '339030',
                        'subelemento' => null,
                        'subelemento_descricao' => null,
                    ],
                ],
            ]);

        $response->assertStatus(302);
        $this->assertDatabaseMissing('dods', [
            'id' => $dod->id,
            'status' => 'aguardando_suprido',
        ]);
    }
}
