<?php
namespace Tests\Feature\Controllers;

use App\Models\ActivityLog;
use App\Models\ConformidadeAnalise;
use App\Models\PrestacaoContas;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConformidadeAnaliseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_conformidade_marca_como_conforme()
    {
        $conformidade = User::factory()->create(['role' => 'conformidade']);
        $suprido = User::factory()->create(['role' => 'suprido']);
        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-30',
            'valor_total' => 500,
            'status' => 'prestacao_contas',
            'data_inicio' => now()->subDays(5)->toDateString(),
            'data_fim' => now()->subDay()->toDateString(),
        ]);
        $prestacao = PrestacaoContas::create([
            'suprimento_id' => $suprimento->id,
            'valor_total' => 100,
            'status' => 'aguardando_conformidade',
        ]);

        $this->actingAs($conformidade)
            ->withSession(['selected_profile' => 'conformidade'])
            ->post(route('conformidade.analise.store', $prestacao->id), [
                'resultado' => 'conforme',
                'observacao' => null,
            ])
            ->assertRedirect(route('prestacao.index'));

        $this->assertDatabaseHas('conformidade_analises', [
            'prestacao_id' => $prestacao->id,
            'resultado' => 'conforme',
            'user_id' => $conformidade->id,
        ]);
        $this->assertDatabaseHas('prestacao_contas', [
            'id' => $prestacao->id,
            'status' => 'aguardando_aprovacao',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => PrestacaoContas::class,
            'loggable_id' => $prestacao->id,
            'action' => 'prestacao_conforme_enviado_ordenador',
        ]);
    }

    public function test_conformidade_marca_nao_conforme_retorna_para_suprido()
    {
        $conformidade = User::factory()->create(['role' => 'conformidade']);
        $suprido = User::factory()->create(['role' => 'suprido']);
        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-31',
            'valor_total' => 600,
            'status' => 'prestacao_contas',
            'data_inicio' => now()->subDays(6)->toDateString(),
            'data_fim' => now()->subDay()->toDateString(),
        ]);
        $prestacao = PrestacaoContas::create([
            'suprimento_id' => $suprimento->id,
            'valor_total' => 150,
            'status' => 'aguardando_conformidade',
        ]);

        $this->actingAs($conformidade)
            ->withSession(['selected_profile' => 'conformidade'])
            ->post(route('conformidade.analise.store', $prestacao->id), [
                'resultado' => 'nao_conforme',
                'observacao' => 'Corrigir notas',
            ])
            ->assertRedirect(route('prestacao.index'));

        $this->assertDatabaseHas('conformidade_analises', [
            'prestacao_id' => $prestacao->id,
            'resultado' => 'nao_conforme',
            'observacao' => 'Corrigir notas',
        ]);
        $this->assertDatabaseHas('prestacao_contas', [
            'id' => $prestacao->id,
            'status' => 'retorno_suprido',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => PrestacaoContas::class,
            'loggable_id' => $prestacao->id,
            'action' => 'prestacao_nao_conforme',
        ]);
    }

    public function test_demandante_nao_acessa_tela_de_conformidade()
    {
        $demandante = User::factory()->create(['role' => 'demandante']);
        $suprido = User::factory()->create(['role' => 'suprido']);
        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-32',
            'valor_total' => 400,
            'status' => 'prestacao_contas',
            'data_inicio' => now()->subDays(3)->toDateString(),
            'data_fim' => now()->subDay()->toDateString(),
        ]);
        $prestacao = PrestacaoContas::create([
            'suprimento_id' => $suprimento->id,
            'valor_total' => 80,
            'status' => 'aguardando_conformidade',
        ]);

        $this->actingAs($demandante)
            ->get(route('conformidade.analise', $prestacao->id))
            ->assertStatus(403);
    }
}
