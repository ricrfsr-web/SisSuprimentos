<?php
namespace Tests\Feature\Controllers\Suprimento;

use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class SuprimentoDocumentControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        parent::tearDown();
        Mockery::close();
    }

    public function test_suprido_baixa_pdf_solicitacao()
    {
        $user = User::factory()->create(['role' => 'suprido']);
        $suprimento = Suprimento::create([
            'user_id' => $user->id,
            'processo_mae' => 'PROC-10',
            'valor_total' => 1000,
            'status' => 'ativo',
            'data_inicio' => now()->toDateString(),
            'data_fim' => now()->addDays(5)->toDateString(),
        ]);

        $pdfMock = Mockery::mock();
        $pdfMock->shouldReceive('setPaper')->andReturnSelf();
        $pdfMock->shouldReceive('download')->andReturn(response('ok', 200));
        \PDF::shouldReceive('loadView')->andReturn($pdfMock);

        $this->actingAs($user)
            ->get(route('suprimentos.pdfSolicitacao', $suprimento->id))
            ->assertStatus(200);
    }

    public function test_usuario_sem_permissao_nao_baixa_pdf_solicitacao()
    {
        $owner = User::factory()->create(['role' => 'suprido']);
        $intruso = User::factory()->create(['role' => 'demandante']);
        $suprimento = Suprimento::create([
            'user_id' => $owner->id,
            'processo_mae' => 'PROC-11',
            'valor_total' => 500,
            'status' => 'ativo',
            'data_inicio' => now()->toDateString(),
            'data_fim' => now()->addDays(2)->toDateString(),
        ]);

        $this->actingAs($intruso)
            ->get(route('suprimentos.pdfSolicitacao', $suprimento->id))
            ->assertStatus(403);
    }

    public function test_conformidade_visualiza_pdf_execucao()
    {
        $owner = User::factory()->create(['role' => 'suprido']);
        $conformidade = User::factory()->create(['role' => 'conformidade']);
        $suprimento = Suprimento::create([
            'user_id' => $owner->id,
            'processo_mae' => 'PROC-12',
            'valor_total' => 800,
            'status' => 'prestacao_contas',
            'data_inicio' => now()->subDays(10)->toDateString(),
            'data_fim' => now()->subDays(1)->toDateString(),
        ]);

        $pdfMock = Mockery::mock();
        $pdfMock->shouldReceive('setPaper')->andReturnSelf();
        $pdfMock->shouldReceive('stream')->andReturn(response('ok', 200));
        \PDF::shouldReceive('loadView')->andReturn($pdfMock);

        $this->actingAs($conformidade)
            ->get(route('suprimentos.pdfExecucao', $suprimento->id))
            ->assertStatus(200);
    }

    public function test_intruso_nao_visualiza_pdf_execucao()
    {
        $owner = User::factory()->create(['role' => 'suprido']);
        $intruso = User::factory()->create(['role' => 'demandante']);
        $suprimento = Suprimento::create([
            'user_id' => $owner->id,
            'processo_mae' => 'PROC-13',
            'valor_total' => 700,
            'status' => 'prestacao_contas',
            'data_inicio' => now()->subDays(5)->toDateString(),
            'data_fim' => now()->subDays(1)->toDateString(),
        ]);

        $this->actingAs($intruso)
            ->get(route('suprimentos.pdfExecucao', $suprimento->id))
            ->assertStatus(403);
    }
}
