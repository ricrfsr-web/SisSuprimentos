<?php

namespace Tests\Feature\Requests\Dod;

use App\Http\Requests\Dod\UpdateDodRequest;
use App\Models\Dod;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

/**
 * Testes para UpdateDodRequest
 * 
 * Testa:
 * - Autorização (can edit specific Dod)
 * - Validação de campos obrigatórios
 * - Data de entrega aceita hoje ou futuro (after_or_equal)
 * - Mensagens de erro em português
 */
class UpdateDodRequestTest extends TestCase
{
    use RefreshDatabase;

    protected User $demandante;
    protected User $otherUser;
    protected Dod $dod;
    protected Suprimento $suprimento;

    protected function setUp(): void
    {
        parent::setUp();

        $this->demandante = User::factory()->create(['role' => 'demandante']);
        $this->otherUser = User::factory()->create(['role' => 'demandante']);
        
        $this->suprimento = Suprimento::factory()->create([
            'proponente_id' => $this->demandante->id
        ]);

        $this->dod = Dod::factory()->create([
            'suprimento_id' => $this->suprimento->id,
            'user_id' => $this->demandante->id,
            'status' => 'retorno_demandante',
        ]);
    }

    /** @test */
    public function demandante_can_edit_own_dod()
    {
        $request = new UpdateDodRequest();
        $request->setUserResolver(fn() => $this->demandante);
        $request->setRouteResolver(fn() => $this->createMockRoute($this->dod));

        $this->assertTrue($request->authorize());
    }

    /** @test */
    public function other_demandante_cannot_edit_dod()
    {
        $request = new UpdateDodRequest();
        $request->setUserResolver(fn() => $this->otherUser);
        $request->setRouteResolver(fn() => $this->createMockRoute($this->dod));

        $this->assertFalse($request->authorize());
    }

    /** @test */
    public function validation_passes_with_valid_data()
    {
        $data = [
            'descricao' => 'Compra de material atualizado',
            'valor' => 200.75,
            'data_entrega' => now()->addDays(10)->format('Y-m-d'),
            'urgencia' => 'urgente',
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function descricao_is_required()
    {
        $data = [
            'valor' => 200.75,
            'data_entrega' => now()->addDays(10)->format('Y-m-d'),
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Descrição do DOD obrigatória.', $validator->errors()->first('descricao'));
    }

    /** @test */
    public function descricao_cannot_exceed_500_characters()
    {
        $data = [
            'descricao' => str_repeat('a', 501),
            'valor' => 200.75,
            'data_entrega' => now()->addDays(10)->format('Y-m-d'),
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Descrição não pode exceder 500 caracteres.', $validator->errors()->first('descricao'));
    }

    /** @test */
    public function valor_is_required()
    {
        $data = [
            'descricao' => 'Compra de material',
            'data_entrega' => now()->addDays(10)->format('Y-m-d'),
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor obrigatório.', $validator->errors()->first('valor'));
    }

    /** @test */
    public function valor_must_be_numeric()
    {
        $data = [
            'descricao' => 'Compra de material',
            'valor' => 'texto',
            'data_entrega' => now()->addDays(10)->format('Y-m-d'),
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor deve ser numérico.', $validator->errors()->first('valor'));
    }

    /** @test */
    public function valor_must_be_at_least_0_01()
    {
        $data = [
            'descricao' => 'Compra de material',
            'valor' => 0.00,
            'data_entrega' => now()->addDays(10)->format('Y-m-d'),
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor deve ser maior que 0,01.', $validator->errors()->first('valor'));
    }

    /** @test */
    public function valor_cannot_exceed_999999_99()
    {
        $data = [
            'descricao' => 'Compra de material',
            'valor' => 1000000.00,
            'data_entrega' => now()->addDays(10)->format('Y-m-d'),
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor não pode exceder 999.999,99.', $validator->errors()->first('valor'));
    }

    /** @test */
    public function data_entrega_is_required()
    {
        $data = [
            'descricao' => 'Compra de material',
            'valor' => 200.75,
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Data de entrega obrigatória.', $validator->errors()->first('data_entrega'));
    }

    /** @test */
    public function data_entrega_must_be_valid_date()
    {
        $data = [
            'descricao' => 'Compra de material',
            'valor' => 200.75,
            'data_entrega' => 'invalid-date',
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Data de entrega inválida.', $validator->errors()->first('data_entrega'));
    }

    /** @test */
    public function data_entrega_accepts_today()
    {
        $data = [
            'descricao' => 'Compra de material',
            'valor' => 200.75,
            'data_entrega' => now()->format('Y-m-d'),
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function data_entrega_accepts_future_date()
    {
        $data = [
            'descricao' => 'Compra de material',
            'valor' => 200.75,
            'data_entrega' => now()->addDays(10)->format('Y-m-d'),
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function data_entrega_cannot_be_in_past()
    {
        $data = [
            'descricao' => 'Compra de material',
            'valor' => 200.75,
            'data_entrega' => now()->subDays(1)->format('Y-m-d'),
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Data de entrega deve ser hoje ou no futuro.', $validator->errors()->first('data_entrega'));
    }

    /** @test */
    public function urgencia_is_optional()
    {
        $data = [
            'descricao' => 'Compra de material',
            'valor' => 200.75,
            'data_entrega' => now()->addDays(10)->format('Y-m-d'),
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function urgencia_must_be_valid_value()
    {
        $data = [
            'descricao' => 'Compra de material',
            'valor' => 200.75,
            'data_entrega' => now()->addDays(10)->format('Y-m-d'),
            'urgencia' => 'invalida',
        ];

        $request = new UpdateDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Urgência inválida. Use: normal ou urgente.', $validator->errors()->first('urgencia'));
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
