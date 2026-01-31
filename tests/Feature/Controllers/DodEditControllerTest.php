<?php
namespace Tests\Feature\Controllers;

use App\Models\ActivityLog;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\PrestacaoContas;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DodEditControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_gestor_acessa_correcao()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $dod = Dod::factory()->create();

        $this->actingAs($gestor)
            ->withSession(['selected_profile' => 'gestor'])
            ->get(route('dods.correcao', $dod->id))
            ->assertStatus(200);
    }

    public function test_gestor_cancela_dod_na_correcao()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $dod = Dod::factory()->create(['status' => 'retorno_demandante']);

        $this->actingAs($gestor)
            ->withSession(['selected_profile' => 'gestor'])
            ->put(route('dods.updateCorrecao', $dod->id), ['acao' => 'cancelar'])
            ->assertRedirect(route('dods.index'));

        $this->assertDatabaseHas('dods', [
            'id' => $dod->id,
            'status' => 'cancelado',
        ]);
    }

    public function test_gestor_reenvia_corrigindo_itens()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $dod = Dod::factory()->create(['status' => 'retorno_demandante']);
        $item = DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Item antigo',
            'quantidade' => 1,
            'valor_unitario_estimado' => 10,
            'codigo_contabil' => '339030',
        ]);

        $payload = [
            'acao' => 'reenviar',
            'justificativa' => 'Nova justificativa detalhada',
            'itens' => [
                $item->id => [
                    'descricao' => 'Item ajustado',
                    'quantidade' => 3,
                    'valor_unitario_estimado' => 25,
                    'codigo_contabil' => '3390.30',
                    'subelemento' => null,
                    'subelemento_descricao' => null,
                ],
            ],
        ];

        $this->actingAs($gestor)
            ->withSession(['selected_profile' => 'gestor'])
            ->put(route('dods.updateCorrecao', $dod->id), $payload)
            ->assertRedirect(route('dods.index'));

        $this->assertDatabaseHas('dods', [
            'id' => $dod->id,
            'status' => 'aguardando_suprido',
            'justificativa' => 'Nova justificativa detalhada',
        ]);

        $this->assertDatabaseHas('dod_items', [
            'id' => $item->id,
            'descricao' => 'Item ajustado',
            'quantidade' => 3,
            'valor_unitario_estimado' => 25,
            'codigo_contabil' => '339030',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => DodItem::class,
            'loggable_id' => $item->id,
            'action' => 'dod_item_editado',
        ]);
    }

    public function test_nao_pode_corrigir_quando_prestacao_ja_enviada()
    {
        $gestor = User::factory()->create(['role' => 'gestor']);
        $suprimento = Suprimento::create([
            'user_id' => User::factory()->create()->id,
            'processo_mae' => 'PROC-LOCK',
            'valor_total' => 500,
            'status' => 'em_execucao',
            'data_inicio' => now()->toDateString(),
            'data_fim' => now()->addDays(2)->toDateString(),
        ]);
        $dod = Dod::factory()->create(['status' => 'retorno_demandante']);
        $item = DodItem::create([
            'dod_id' => $dod->id,
            'descricao' => 'Item',
            'quantidade' => 1,
            'valor_unitario_estimado' => 10,
            'codigo_contabil' => '339030',
        ]);
        $prestacao = PrestacaoContas::create([
            'suprimento_id' => $suprimento->id,
            'valor_total' => 100,
            'status' => 'aguardando_conformidade',
        ]);
        $prestacao->dods()->attach($dod->id, ['valor_incluido' => 0, 'observacao' => null]);

        $response = $this->actingAs($gestor)
            ->withSession(['selected_profile' => 'gestor'])
            ->put(route('dods.updateCorrecao', $dod->id), [
                'acao' => 'reenviar',
                'justificativa' => 'Tentativa bloqueada',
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
        $this->assertDatabaseHas('dods', [
            'id' => $dod->id,
            'status' => 'retorno_demandante',
        ]);
    }
}
