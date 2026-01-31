<?php
namespace Tests\Feature\Controllers;

use App\Models\PrestacaoContas;
use App\Models\Suprimento;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class PrestacaoDocumentControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        parent::tearDown();
        Mockery::close();
    }

    public function test_gera_pdf_prestacao_de_contas()
    {
        $suprido = User::factory()->create(['role' => 'suprido']);
        $suprimento = Suprimento::create([
            'user_id' => $suprido->id,
            'processo_mae' => 'PROC-20',
            'valor_total' => 1200,
            'status' => 'prestacao_contas',
            'data_inicio' => now()->subDays(5)->toDateString(),
            'data_fim' => now()->subDay()->toDateString(),
        ]);

        $prestacao = PrestacaoContas::create([
            'suprimento_id' => $suprimento->id,
            'valor_total' => 200,
            'status' => 'aguardando_conformidade',
        ]);

        $pdfMock = Mockery::mock();
        $pdfMock->shouldReceive('setPaper')->andReturnSelf();
        $pdfMock->shouldReceive('stream')->andReturn(response('ok', 200));
        Pdf::shouldReceive('loadView')->andReturn($pdfMock);

        $this->actingAs($suprido)
            ->get(route('prestacao.pdf', $prestacao->id))
            ->assertStatus(200);
    }
}
