<?php

namespace Tests\Feature\Auth;

use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConformidadePolicyTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $conformidade;
    protected User $demandante;
    protected User $gestor;

    protected Suprimento $suprimento;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->conformidade = User::factory()->create(['role' => 'conformidade']);
        $this->demandante = User::factory()->create(['role' => 'demandante']);
        $this->gestor = User::factory()->create(['role' => 'gestor']);

        $this->suprimento = Suprimento::factory()->create(['user_id' => $this->demandante->id]);
    }

    /**
     * @test
     */
    public function admin_can_access_conformidade()
    {
        $this->assertTrue($this->admin->can('viewAny', Suprimento::class));
    }

    /**
     * @test
     */
    public function conformidade_can_access_conformidade()
    {
        $this->assertTrue($this->conformidade->can('viewAny', Suprimento::class));
    }

    /**
     * @test
     */
    public function demandante_cannot_access_conformidade()
    {
        $this->assertFalse($this->demandante->can('viewAny', Suprimento::class));
    }

    /**
     * @test
     */
    public function admin_can_analyze()
    {
        $this->assertTrue($this->admin->can('analyze', $this->suprimento));
    }

    /**
     * @test
     */
    public function conformidade_can_analyze()
    {
        $this->assertTrue($this->conformidade->can('analyze', $this->suprimento));
    }

    /**
     * @test
     */
    public function demandante_cannot_analyze()
    {
        $this->assertFalse($this->demandante->can('analyze', $this->suprimento));
    }

    /**
     * @test
     */
    public function gestor_cannot_analyze()
    {
        $this->assertFalse($this->gestor->can('analyze', $this->suprimento));
    }

    /**
     * @test
     */
    public function admin_can_julgar()
    {
        $this->assertTrue($this->admin->can('julgar', $this->suprimento));
    }

    /**
     * @test
     */
    public function conformidade_can_julgar()
    {
        $this->assertTrue($this->conformidade->can('julgar', $this->suprimento));
    }

    /**
     * @test
     */
    public function demandante_cannot_julgar()
    {
        $this->assertFalse($this->demandante->can('julgar', $this->suprimento));
    }

    /**
     * @test
     */
    public function admin_can_adicionar_observacao()
    {
        $this->assertTrue($this->admin->can('adicionarObservacao', $this->suprimento));
    }

    /**
     * @test
     */
    public function conformidade_can_adicionar_observacao()
    {
        $this->assertTrue($this->conformidade->can('adicionarObservacao', $this->suprimento));
    }

    /**
     * @test
     */
    public function proprietario_can_adicionar_observacao()
    {
        $this->assertTrue($this->demandante->can('adicionarObservacao', $this->suprimento));
    }

    /**
     * @test
     */
    public function other_demandante_cannot_adicionar_observacao()
    {
        $other_demandante = User::factory()->create(['role' => 'demandante']);
        $this->assertFalse($other_demandante->can('adicionarObservacao', $this->suprimento));
    }

    /**
     * @test
     */
    public function admin_can_update_checklist()
    {
        $this->assertTrue($this->admin->can('updateChecklist', $this->suprimento));
    }

    /**
     * @test
     */
    public function conformidade_can_update_checklist()
    {
        $this->assertTrue($this->conformidade->can('updateChecklist', $this->suprimento));
    }

    /**
     * @test
     */
    public function demandante_cannot_update_checklist()
    {
        $this->assertFalse($this->demandante->can('updateChecklist', $this->suprimento));
    }

    /**
     * @test
     */
    public function admin_can_aprovar()
    {
        $this->assertTrue($this->admin->can('aprovar', $this->suprimento));
    }

    /**
     * @test
     */
    public function conformidade_can_aprovar()
    {
        $this->assertTrue($this->conformidade->can('aprovar', $this->suprimento));
    }

    /**
     * @test
     */
    public function demandante_cannot_aprovar()
    {
        $this->assertFalse($this->demandante->can('aprovar', $this->suprimento));
    }

    /**
     * @test
     */
    public function gestor_cannot_aprovar()
    {
        $this->assertFalse($this->gestor->can('aprovar', $this->suprimento));
    }
}
