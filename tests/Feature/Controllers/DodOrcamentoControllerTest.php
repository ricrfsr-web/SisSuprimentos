<?php
namespace Tests\Feature\Controllers;

use App\Models\ActivityLog;
use App\Models\Dod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DodOrcamentoControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_demandante_faz_upload_de_orcamento_pdf()
    {
        Storage::fake('public');
        $demandante = User::factory()->create(['role' => 'demandante']);
        $dod = Dod::factory()->create([
            'user_id' => $demandante->id,
            'status' => 'em_analise',
        ]);

        $file = UploadedFile::fake()->create('orcamento.pdf', 100, 'application/pdf');

        $this->actingAs($demandante)
            ->post(route('dods.uploadOrcamento', $dod->id), ['orcamento_pdf' => $file])
            ->assertStatus(302)
            ->assertSessionHasNoErrors();

        $dod->refresh();
        $this->assertNotNull($dod->orcamento_pdf);
        Storage::disk('public')->assertExists($dod->orcamento_pdf);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Dod::class,
            'loggable_id' => $dod->id,
            'action' => 'orcamento_atualizado',
        ]);
    }

    public function test_nao_pode_alterar_orcamento_apos_aprovacao()
    {
        $demandante = User::factory()->create(['role' => 'demandante']);
        $dod = Dod::factory()->create([
            'user_id' => $demandante->id,
            'status' => 'aprovado_ordenador',
        ]);

        $file = UploadedFile::fake()->create('orcamento.pdf', 100, 'application/pdf');

        $this->actingAs($demandante)
            ->post(route('dods.uploadOrcamento', $dod->id), ['orcamento_pdf' => $file])
            ->assertStatus(302)
            ->assertSessionHasErrors();
    }

    public function test_remove_orcamento_sucesso()
    {
        Storage::fake('public');
        $demandante = User::factory()->create(['role' => 'demandante']);
        $dod = Dod::factory()->create([
            'user_id' => $demandante->id,
            'status' => 'em_analise',
            'orcamento_pdf' => 'orcamentos/old.pdf',
        ]);
        Storage::disk('public')->put($dod->orcamento_pdf, 'conteudo');

        $this->actingAs($demandante)
            ->delete(route('dods.removeOrcamento', $dod->id))
            ->assertStatus(302)
            ->assertSessionHasNoErrors();

        $dod->refresh();
        $this->assertNull($dod->orcamento_pdf);
        Storage::disk('public')->assertMissing('orcamentos/old.pdf');
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Dod::class,
            'loggable_id' => $dod->id,
            'action' => 'orcamento_removido',
        ]);
    }

    public function test_upload_corrigido_pos_aceite()
    {
        Storage::fake('public');
        $demandante = User::factory()->create(['role' => 'demandante']);
        $dod = Dod::factory()->create([
            'user_id' => $demandante->id,
            'status' => 'aguardando_suprido',
        ]);

        $file = UploadedFile::fake()->create('orcamento_corrigido.pdf', 120, 'application/pdf');

        $this->actingAs($demandante)
            ->post(route('dods.uploadOrcamentoCorrigido', $dod->id), ['orcamento_corrigido_pdf' => $file])
            ->assertStatus(302)
            ->assertSessionHasNoErrors();

        $dod->refresh();
        $this->assertNotNull($dod->orcamento_corrigido_pdf);
        Storage::disk('public')->assertExists($dod->orcamento_corrigido_pdf);
        $this->assertDatabaseHas('activity_logs', [
            'loggable_type' => Dod::class,
            'loggable_id' => $dod->id,
            'action' => 'orcamento_corrigido_atualizado',
        ]);
    }
}
