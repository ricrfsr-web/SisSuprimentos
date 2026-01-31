<?php

namespace Tests\Feature\Requests\Dod;

use App\Http\Requests\Dod\ReturnDodRequest;
use App\Models\Dod;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

/**
 * Testes para ReturnDodRequest
 * 
 * Testa:
 * - Autorização (returnToDemandante, returnToGestor)
 * - Validação de motivo obrigatório
 * - Validação de destinatário obrigatório
 * - Mensagens de erro em português
 */
class ReturnDodRequestTest extends TestCase
{
    use RefreshDatabase;

    protected User $gestor;
    protected User $suprido;
    protected User $demandante;
    protected Dod $dod;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gestor = User::factory()->create(['role' => 'gestor']);
        $this->suprido = User::factory()->create(['role' => 'suprido']);
        $this->demandante = User::factory()->create(['role' => 'demandante']);
        
        $suprimento = Suprimento::factory()->create([
            'proponente_id' => $this->demandante->id,
            'user_id' => $this->suprido->id,
        ]);

        $this->dod = Dod::factory()->create([
            'suprimento_id' => $suprimento->id,
            'user_id' => $this->demandante->id,
            'status' => 'em_analise',
        ]);
    }

    /** @test */
    public function gestor_can_return_to_demandante()
    {
        $request = new ReturnDodRequest();
        $request->setUserResolver(fn() => $this->gestor);
        $request->setRouteResolver(fn() => $this->createMockRoute($this->dod));
        $request->merge(['destinatario' => 'demandante']);

        $this->assertTrue($request->authorize());
    }

    /** @test */
    public function suprido_can_return_to_gestor()
    {
        $request = new ReturnDodRequest();
        $request->setUserResolver(fn() => $this->suprido);
        $request->setRouteResolver(fn() => $this->createMockRoute($this->dod));
        $request->merge(['destinatario' => 'gestor']);

        $this->assertTrue($request->authorize());
    }

    /** @test */
    public function validation_passes_with_valid_data()
    {
        $data = [
            'motivo' => 'Falta de informações no DOD',
            'destinatario' => 'demandante',
        ];

        $request = new ReturnDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function motivo_is_required()
    {
        $data = ['destinatario' => 'demandante'];

        $request = new ReturnDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Motivo da devolução obrigatório.', $validator->errors()->first('motivo'));
    }

    /** @test */
    public function motivo_cannot_exceed_500_characters()
    {
        $data = [
            'motivo' => str_repeat('a', 501),
            'destinatario' => 'demandante',
        ];

        $request = new ReturnDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Motivo não pode exceder 500 caracteres.', $validator->errors()->first('motivo'));
    }

    /** @test */
    public function destinatario_is_required()
    {
        $data = ['motivo' => 'Falta de informações'];

        $request = new ReturnDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Destinatário obrigatório.', $validator->errors()->first('destinatario'));
    }

    /** @test */
    public function destinatario_must_be_valid_value()
    {
        $data = [
            'motivo' => 'Falta de informações',
            'destinatario' => 'invalido',
        ];

        $request = new ReturnDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Destinatário deve ser: demandante ou gestor.', $validator->errors()->first('destinatario'));
    }

    /** @test */
    public function destinatario_accepts_demandante_and_gestor()
    {
        $validValues = ['demandante', 'gestor'];

        foreach ($validValues as $value) {
            $data = [
                'motivo' => 'Falta de informações',
                'destinatario' => $value,
            ];

            $request = new ReturnDodRequest();
            $validator = Validator::make($data, $request->rules(), $request->messages());

            $this->assertTrue($validator->passes(), "Destinatário '{$value}' deveria ser válido.");
        }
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
