<?php

namespace Tests\Feature\Auth;

use App\Models\PrestacaoContas;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrestacaoPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $demandante;
    protected User $suprido;
    protected User $conformidade;
    protected User $ordenador;
    protected User $dicom;

    protected Suprimento $suprimento;
    protected PrestacaoContas $prestacao;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->demandante = User::factory()->create(['role' => 'demandante']);
        $this->suprido = User::factory()->create(['role' => 'suprido']);
        $this->conformidade = User::factory()->create(['role' => 'conformidade']);
        $this->ordenador = User::factory()->create(['role' => 'ordenador']);
        $this->dicom = User::factory()->create(['role' => 'dicom']);

        $this->suprimento = Suprimento::factory()->create(['user_id' => $this->demandante->id]);
        $this->prestacao = PrestacaoContas::factory()->create(['suprimento_id' => $this->suprimento->id]);
    }

    /**
     * @test
     */
    public function admin_can_view_any_prestacoes()
    {
        $this->assertTrue($this->admin->can('viewAny', PrestacaoContas::class));
    }

    /**
     * @test
     */
    public function demandante_can_view_any_prestacoes()
    {
        $this->assertTrue($this->demandante->can('viewAny', PrestacaoContas::class));
    }

    /**
     * @test
     */
    public function conformidade_can_view_any_prestacoes()
    {
        $this->assertTrue($this->conformidade->can('viewAny', PrestacaoContas::class));
    }

    /**
     * @test
     */
    public function ordenador_can_view_any_prestacoes()
    {
        $this->assertTrue($this->ordenador->can('viewAny', PrestacaoContas::class));
    }

    /**
     * @test
     */
    public function admin_can_view_specific_prestacao()
    {
        $this->assertTrue($this->admin->can('view', $this->prestacao));
    }

    /**
     * @test
     */
    public function proprietario_can_view_own_prestacao()
    {
        $this->assertTrue($this->demandante->can('view', $this->prestacao));
    }

    /**
     * @test
     */
    public function conformidade_can_view_any_prestacao()
    {
        $this->assertTrue($this->conformidade->can('view', $this->prestacao));
    }

    /**
     * @test
     */
    public function ordenador_can_view_any_prestacao()
    {
        $this->assertTrue($this->ordenador->can('view', $this->prestacao));
    }

    /**
     * @test
     */
    public function non_proprietario_cannot_view_prestacao()
    {
        $other_suprimento = Suprimento::factory()->create(['user_id' => User::factory()->create(['role' => 'demandante'])->id]);
        $other_prestacao = PrestacaoContas::factory()->create(['suprimento_id' => $other_suprimento->id]);

        $this->assertFalse($this->demandante->can('view', $other_prestacao));
    }

    /**
     * @test
     */
    public function admin_demandante_suprido_can_create_prestacao()
    {
        $this->assertTrue($this->admin->can('create', PrestacaoContas::class));
        $this->assertTrue($this->demandante->can('create', PrestacaoContas::class));
        $this->assertTrue($this->suprido->can('create', PrestacaoContas::class));
    }

    /**
     * @test
     */
    public function conformidade_cannot_create_prestacao()
    {
        $this->assertFalse($this->conformidade->can('create', PrestacaoContas::class));
    }

    /**
     * @test
     */
    public function admin_can_enviar_prestacao()
    {
        $this->assertTrue($this->admin->can('enviar', $this->prestacao));
    }

    /**
     * @test
     */
    public function proprietario_can_enviar_prestacao()
    {
        $this->assertTrue($this->demandante->can('enviar', $this->prestacao));
    }

    /**
     * @test
     */
    public function non_proprietario_cannot_enviar_prestacao()
    {
        $other_suprimento = Suprimento::factory()->create(['user_id' => User::factory()->create(['role' => 'demandante'])->id]);
        $other_prestacao = PrestacaoContas::factory()->create(['suprimento_id' => $other_suprimento->id]);

        $this->assertFalse($this->demandante->can('enviar', $other_prestacao));
    }

    /**
     * @test
     */
    public function admin_can_enviar_para_conformidade()
    {
        $this->assertTrue($this->admin->can('enviarParaConformidade', $this->prestacao));
    }

    /**
     * @test
     */
    public function proprietario_can_enviar_para_conformidade()
    {
        $this->assertTrue($this->demandante->can('enviarParaConformidade', $this->prestacao));
    }

    /**
     * @test
     */
    public function conformidade_cannot_enviar_para_conformidade()
    {
        $this->assertFalse($this->conformidade->can('enviarParaConformidade', $this->prestacao));
    }

    /**
     * @test
     */
    public function admin_can_reverter_prestacao()
    {
        $this->assertTrue($this->admin->can('reverter', $this->prestacao));
    }

    /**
     * @test
     */
    public function proprietario_can_reverter_prestacao()
    {
        $this->assertTrue($this->demandante->can('reverter', $this->prestacao));
    }

    /**
     * @test
     */
    public function non_proprietario_cannot_reverter_prestacao()
    {
        $this->assertFalse($this->conformidade->can('reverter', $this->prestacao));
    }

    /**
     * @test
     */
    public function admin_can_processar_conformidade()
    {
        $this->assertTrue($this->admin->can('processarConformidade', $this->prestacao));
    }

    /**
     * @test
     */
    public function conformidade_can_processar_conformidade()
    {
        $this->assertTrue($this->conformidade->can('processarConformidade', $this->prestacao));
    }

    /**
     * @test
     */
    public function proprietario_cannot_processar_conformidade()
    {
        $this->assertFalse($this->demandante->can('processarConformidade', $this->prestacao));
    }

    /**
     * @test
     */
    public function admin_can_approve_prestacao()
    {
        $this->assertTrue($this->admin->can('approve', $this->prestacao));
    }

    /**
     * @test
     */
    public function ordenador_can_approve_prestacao()
    {
        $this->assertTrue($this->ordenador->can('approve', $this->prestacao));
    }

    /**
     * @test
     */
    public function proprietario_cannot_approve_prestacao()
    {
        $this->assertFalse($this->demandante->can('approve', $this->prestacao));
    }

    /**
     * @test
     */
    public function conformidade_cannot_approve_prestacao()
    {
        $this->assertFalse($this->conformidade->can('approve', $this->prestacao));
    }

    /**
     * @test
     */
    public function admin_can_view_documents()
    {
        $this->assertTrue($this->admin->can('viewDocuments', $this->prestacao));
    }

    /**
     * @test
     */
    public function proprietario_can_view_documents()
    {
        $this->assertTrue($this->demandante->can('viewDocuments', $this->prestacao));
    }

    /**
     * @test
     */
    public function conformidade_can_view_documents()
    {
        $this->assertTrue($this->conformidade->can('viewDocuments', $this->prestacao));
    }

    /**
     * @test
     */
    public function ordenador_can_view_documents()
    {
        $this->assertTrue($this->ordenador->can('viewDocuments', $this->prestacao));
    }

    /**
     * @test
     */
    public function dicom_can_view_documents()
    {
        $this->assertTrue($this->dicom->can('viewDocuments', $this->prestacao));
    }

    /**
     * @test
     */
    public function admin_can_generate_documents()
    {
        $this->assertTrue($this->admin->can('generateDocuments', $this->prestacao));
    }

    /**
     * @test
     */
    public function proprietario_can_generate_documents()
    {
        $this->assertTrue($this->demandante->can('generateDocuments', $this->prestacao));
    }

    /**
     * @test
     */
    public function conformidade_can_generate_documents()
    {
        $this->assertTrue($this->conformidade->can('generateDocuments', $this->prestacao));
    }

    /**
     * @test
     */
    public function admin_can_view_pending()
    {
        $this->assertTrue($this->admin->can('viewPending', PrestacaoContas::class));
    }

    /**
     * @test
     */
    public function conformidade_can_view_pending()
    {
        $this->assertTrue($this->conformidade->can('viewPending', PrestacaoContas::class));
    }

    /**
     * @test
     */
    public function proprietario_cannot_view_pending()
    {
        $this->assertFalse($this->demandante->can('viewPending', PrestacaoContas::class));
    }
}
