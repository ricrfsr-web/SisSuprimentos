<?php

namespace Tests\Feature\Requests\Dod;

use App\Http\Requests\Dod\AnaliseDodRequest;
use App\Models\Dod;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

/**
 * Testes para AnaliseDodRequest
 * 
 * Testa:
 * - Autorização (can analyze DOD)
 * - Validação de status (pendente, deferido, indeferido)
 * - Observação obrigatória ao indeferir
 * - Mensagens de erro em português
 */
class AnaliseDodRequestTest extends TestCase
{
    use RefreshDatabase;

    protected User $gestor;
    protected User $demandante;
    protected Dod $dod;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gestor = User::factory()->create(['role' => 'gestor']);
        $this->demandante = User::factory()->create(['role' => 'demandante']);
        
        $suprimento = Suprimento::factory()->create([
            'proponente_id' => $this->demandante->id
        ]);

        $this->dod = Dod::factory()->create([
            'suprimento_id' => $suprimento->id,
            'user_id' => $this->demandante->id,
            'status' => 'em_analise',
        ]);
    }

    /** @test */
    public function gestor_can_analyze_dod()
    {
        $request = new AnaliseDodRequest();
        $request->setUserResolver(fn() => $this->gestor);
        $request->setRouteResolver(fn() => $this->createMockRoute($this->dod));

        $this->assertTrue($request->authorize());
    }

    /** @test */
    public function demandante_cannot_analyze_dod()
    {
        $request = new AnaliseDodRequest();
        $request->setUserResolver(fn() => $this->demandante);
        $request->setRouteResolver(fn() => $this->createMockRoute($this->dod));

        $this->assertFalse($request->authorize());
    }

    /** @test */
    public function validation_passes_with_deferido_status()
    {
        $data = ['status' => 'deferido'];

        $request = new AnaliseDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function validation_passes_with_pendente_status()
    {
        $data = ['status' => 'pendente'];

        $request = new AnaliseDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function validation_passes_with_indeferido_and_observacao()
    {
        $data = [
            'status' => 'indeferido',
            'observacao' => 'Valor muito alto para o item solicitado.',
        ];

        $request = new AnaliseDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function status_is_required()
    {
        $data = [];

        $request = new AnaliseDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Status obrigatório.', $validator->errors()->first('status'));
    }

    /** @test */
    public function status_must_be_valid_value()
    {
        $data = ['status' => 'invalido'];

        $request = new AnaliseDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Status inválido. Opções: pendente, deferido ou indeferido.', $validator->errors()->first('status'));
    }

    /** @test */
    public function observacao_is_required_when_indeferido()
    {
        $data = ['status' => 'indeferido'];

        $request = new AnaliseDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Observação obrigatória ao indeferir DOD.', $validator->errors()->first('observacao'));
    }

    /** @test */
    public function observacao_is_not_required_for_deferido()
    {
        $data = ['status' => 'deferido'];

        $request = new AnaliseDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function observacao_is_not_required_for_pendente()
    {
        $data = ['status' => 'pendente'];

        $request = new AnaliseDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function observacao_cannot_exceed_500_characters()
    {
        $data = [
            'status' => 'indeferido',
            'observacao' => str_repeat('a', 501),
        ];

        $request = new AnaliseDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Observação não pode exceder 500 caracteres.', $validator->errors()->first('observacao'));
    }

    /**
     * Cria um mock de Route com parâmetro 'dod'
     */
    protected function createMockRoute(Dod $dod)
    {
        return new class($dod) {
            public function __construct(protected Dod $dod) {}
            public function parameter($key) {
                return $key === 'dod' ? $this->dod : null;
            }
        };
    }
}
