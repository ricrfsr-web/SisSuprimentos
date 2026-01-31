<?php

namespace Tests\Feature\Auth;

use App\Models\Dod;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DodPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $demandante;
    protected User $suprido;
    protected User $gestor;
    protected User $dicom;
    protected User $ordenador;

    protected Dod $dod;
    protected Suprimento $suprimento;

    protected function setUp(): void
    {
        parent::setUp();

        // Criar usuários com diferentes roles
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->demandante = User::factory()->create(['role' => 'demandante']);
        $this->suprido = User::factory()->create(['role' => 'suprido']);
        $this->gestor = User::factory()->create(['role' => 'gestor']);
        $this->dicom = User::factory()->create(['role' => 'dicom']);
        $this->ordenador = User::factory()->create(['role' => 'ordenador']);

        // Criar suprimento do suprido
        $this->suprimento = Suprimento::factory()->create(['user_id' => $this->suprido->id]);

        // Criar DOD do demandante vinculado ao suprimento
        $this->dod = Dod::factory()->create([
            'user_id' => $this->demandante->id,
            'suprimento_id' => $this->suprimento->id,
        ]);
    }

    /**
     * @test
     */
    public function admin_can_view_any_dods()
    {
        $this->assertTrue($this->admin->can('viewAny', Dod::class));
    }

    /**
     * @test
     */
    public function demandante_can_view_any_dods()
    {
        $this->assertTrue($this->demandante->can('viewAny', Dod::class));
    }

    /**
     * @test
     */
    public function admin_can_view_specific_dod()
    {
        $this->assertTrue($this->admin->can('view', $this->dod));
    }

    /**
     * @test
     */
    public function demandante_can_view_own_dod()
    {
        $this->assertTrue($this->demandante->can('view', $this->dod));
    }

    /**
     * @test
     */
    public function demandante_cannot_view_other_dod()
    {
        $other_dod = Dod::factory()->create(['user_id' => User::factory()->create(['role' => 'demandante'])->id]);

        $this->assertFalse($this->demandante->can('view', $other_dod));
    }

    /**
     * @test
     */
    public function suprido_can_view_dod_linked_to_suprimento()
    {
        $this->assertTrue($this->suprido->can('view', $this->dod));
    }

    /**
     * @test
     */
    public function suprido_cannot_view_other_dod()
    {
        $other_suprimento = Suprimento::factory()->create(['user_id' => User::factory()->create(['role' => 'suprido'])->id]);
        $other_dod = Dod::factory()->create(['suprimento_id' => $other_suprimento->id]);

        $this->assertFalse($this->suprido->can('view', $other_dod));
    }

    /**
     * @test
     */
    public function gestor_can_view_any_dod()
    {
        $this->assertTrue($this->gestor->can('view', $this->dod));
    }

    /**
     * @test
     */
    public function dicom_can_view_any_dod()
    {
        $this->assertTrue($this->dicom->can('view', $this->dod));
    }

    /**
     * @test
     */
    public function ordenador_can_view_any_dod()
    {
        $this->assertTrue($this->ordenador->can('view', $this->dod));
    }

    /**
     * @test
     */
    public function only_admin_demandante_and_suprido_can_create_dod()
    {
        $this->assertTrue($this->admin->can('create', Dod::class));
        $this->assertTrue($this->demandante->can('create', Dod::class));
        $this->assertTrue($this->suprido->can('create', Dod::class));
        $this->assertFalse($this->gestor->can('create', Dod::class));
        $this->assertFalse($this->dicom->can('create', Dod::class));
        $this->assertFalse($this->ordenador->can('create', Dod::class));
    }

    /**
     * @test
     */
    public function only_admin_can_edit_others_dod()
    {
        $this->assertTrue($this->admin->can('edit', $this->dod));
    }

    /**
     * @test
     */
    public function demandante_can_edit_own_dod_in_retorno_demandante_status()
    {
        $this->dod->update(['status' => 'retorno_demandante']);

        $this->assertTrue($this->demandante->can('edit', $this->dod));
    }

    /**
     * @test
     */
    public function demandante_can_edit_own_dod_in_em_analise_status()
    {
        $this->dod->update(['status' => 'em_analise']);

        $this->assertTrue($this->demandante->can('edit', $this->dod));
    }

    /**
     * @test
     */
    public function demandante_cannot_edit_own_dod_in_other_status()
    {
        $this->dod->update(['status' => 'aprovado_para_compra']);

        $this->assertFalse($this->demandante->can('edit', $this->dod));
    }

    /**
     * @test
     */
    public function demandante_cannot_edit_other_dod()
    {
        $other_dod = Dod::factory()->create(['user_id' => User::factory()->create(['role' => 'demandante'])->id]);

        $this->assertFalse($this->demandante->can('edit', $other_dod));
    }

    /**
     * @test
     */
    public function only_gestor_dicom_admin_can_analyze_dod()
    {
        $this->assertTrue($this->admin->can('analyze', $this->dod));
        $this->assertTrue($this->gestor->can('analyze', $this->dod));
        $this->assertTrue($this->dicom->can('analyze', $this->dod));
        $this->assertFalse($this->demandante->can('analyze', $this->dod));
        $this->assertFalse($this->suprido->can('analyze', $this->dod));
        $this->assertFalse($this->ordenador->can('analyze', $this->dod));
    }

    /**
     * @test
     */
    public function only_gestor_dicom_admin_can_return_to_demandante()
    {
        $this->assertTrue($this->admin->can('returnToDemandante', $this->dod));
        $this->assertTrue($this->gestor->can('returnToDemandante', $this->dod));
        $this->assertTrue($this->dicom->can('returnToDemandante', $this->dod));
        $this->assertFalse($this->demandante->can('returnToDemandante', $this->dod));
    }

    /**
     * @test
     */
    public function only_suprido_and_admin_can_return_to_dicom()
    {
        $this->assertTrue($this->admin->can('returnToDicom', $this->dod));
        $this->assertTrue($this->suprido->can('returnToDicom', $this->dod));
        $this->assertFalse($this->demandante->can('returnToDicom', $this->dod));
        $this->assertFalse($this->gestor->can('returnToDicom', $this->dod));
    }

    /**
     * @test
     */
    public function only_suprido_and_admin_can_return_to_gestor()
    {
        $this->dod->update(['status' => 'aprovado_para_compra']);

        $this->assertTrue($this->admin->can('returnToGestor', $this->dod));
        $this->assertTrue($this->suprido->can('returnToGestor', $this->dod));
        $this->assertFalse($this->demandante->can('returnToGestor', $this->dod));
    }

    /**
     * @test
     */
    public function suprido_cannot_return_to_gestor_if_status_not_allows()
    {
        $this->dod->update(['status' => 'em_analise']);

        $this->assertFalse($this->suprido->can('returnToGestor', $this->dod));
    }

    /**
     * @test
     */
    public function only_suprido_and_admin_can_accept_purchase()
    {
        $this->assertTrue($this->admin->can('acceptPurchase', $this->dod));
        $this->assertTrue($this->suprido->can('acceptPurchase', $this->dod));
        $this->assertFalse($this->demandante->can('acceptPurchase', $this->dod));
        $this->assertFalse($this->gestor->can('acceptPurchase', $this->dod));
    }

    /**
     * @test
     */
    public function only_admin_and_ordenador_can_order_purchase()
    {
        $this->assertTrue($this->admin->can('ordenarCompra', $this->dod));
        $this->assertTrue($this->ordenador->can('ordenarCompra', $this->dod));
        $this->assertFalse($this->demandante->can('ordenarCompra', $this->dod));
        $this->assertFalse($this->suprido->can('ordenarCompra', $this->dod));
    }

    /**
     * @test
     */
    public function only_admin_gestor_dicom_suprido_can_manage_orcamento()
    {
        $this->assertTrue($this->admin->can('manageOrcamento', $this->dod));
        $this->assertTrue($this->gestor->can('manageOrcamento', $this->dod));
        $this->assertTrue($this->dicom->can('manageOrcamento', $this->dod));
        $this->assertTrue($this->suprido->can('manageOrcamento', $this->dod));
        $this->assertFalse($this->demandante->can('manageOrcamento', $this->dod));
    }

    /**
     * @test
     */
    public function only_admin_and_gestor_can_manage_compra()
    {
        $this->assertTrue($this->admin->can('manageCompra', $this->dod));
        $this->assertTrue($this->gestor->can('manageCompra', $this->dod));
        $this->assertFalse($this->demandante->can('manageCompra', $this->dod));
        $this->assertFalse($this->suprido->can('manageCompra', $this->dod));
    }
}
