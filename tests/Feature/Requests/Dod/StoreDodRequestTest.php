<?php

namespace Tests\Feature\Requests\Dod;

use App\Http\Requests\Dod\StoreDodRequest;
use App\Models\Dod;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

/**
 * Testes para StoreDodRequest
 * 
 * Testa:
 * - Autorização (can create Dod)
 * - Validação de campos obrigatórios
 * - Validação de formatos e limites
 * - Mensagens de erro em português
 */
class StoreDodRequestTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $demandante;
    protected User $unauthorized;
    protected Suprimento $suprimento;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->demandante = User::factory()->create(['role' => 'demandante']);
        $this->unauthorized = User::factory()->create(['role' => 'suprido']);
        
        $this->suprimento = Suprimento::factory()->create([
            'proponente_id' => $this->demandante->id
        ]);
    }

    /** @test */
    public function admin_can_create_dod()
    {
        $request = new StoreDodRequest();
        $request->setUserResolver(fn() => $this->admin);

        $this->assertTrue($request->authorize());
    }

    /** @test */
    public function demandante_can_create_dod()
    {
        $request = new StoreDodRequest();
        $request->setUserResolver(fn() => $this->demandante);

        $this->assertTrue($request->authorize());
    }

    /** @test */
    public function validation_passes_with_valid_data()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'descricao' => 'Compra de material',
            'valor' => 100.50,
            'data_entrega' => now()->addDays(5)->format('Y-m-d'),
            'urgencia' => 'normal',
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function suprimento_id_is_required()
    {
        $data = [
            'descricao' => 'Compra de material',
            'valor' => 100.50,
            'data_entrega' => now()->addDays(5)->format('Y-m-d'),
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Suprimento obrigatório.', $validator->errors()->first('suprimento_id'));
    }

    /** @test */
    public function suprimento_id_must_exist_in_database()
    {
        $data = [
            'suprimento_id' => 99999,
            'descricao' => 'Compra de material',
            'valor' => 100.50,
            'data_entrega' => now()->addDays(5)->format('Y-m-d'),
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Suprimento não encontrado.', $validator->errors()->first('suprimento_id'));
    }

    /** @test */
    public function descricao_is_required()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'valor' => 100.50,
            'data_entrega' => now()->addDays(5)->format('Y-m-d'),
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Descrição do DOD obrigatória.', $validator->errors()->first('descricao'));
    }

    /** @test */
    public function descricao_cannot_exceed_500_characters()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'descricao' => str_repeat('a', 501),
            'valor' => 100.50,
            'data_entrega' => now()->addDays(5)->format('Y-m-d'),
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Descrição não pode exceder 500 caracteres.', $validator->errors()->first('descricao'));
    }

    /** @test */
    public function valor_is_required()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'descricao' => 'Compra de material',
            'data_entrega' => now()->addDays(5)->format('Y-m-d'),
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor obrigatório.', $validator->errors()->first('valor'));
    }

    /** @test */
    public function valor_must_be_numeric()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'descricao' => 'Compra de material',
            'valor' => 'abc',
            'data_entrega' => now()->addDays(5)->format('Y-m-d'),
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor deve ser numérico.', $validator->errors()->first('valor'));
    }

    /** @test */
    public function valor_must_be_at_least_0_01()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'descricao' => 'Compra de material',
            'valor' => 0.00,
            'data_entrega' => now()->addDays(5)->format('Y-m-d'),
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor deve ser maior que 0,01.', $validator->errors()->first('valor'));
    }

    /** @test */
    public function valor_cannot_exceed_999999_99()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'descricao' => 'Compra de material',
            'valor' => 1000000.00,
            'data_entrega' => now()->addDays(5)->format('Y-m-d'),
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor não pode exceder 999.999,99.', $validator->errors()->first('valor'));
    }

    /** @test */
    public function data_entrega_is_required()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'descricao' => 'Compra de material',
            'valor' => 100.50,
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Data de entrega obrigatória.', $validator->errors()->first('data_entrega'));
    }

    /** @test */
    public function data_entrega_must_be_valid_date()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'descricao' => 'Compra de material',
            'valor' => 100.50,
            'data_entrega' => 'not-a-date',
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Data de entrega inválida.', $validator->errors()->first('data_entrega'));
    }

    /** @test */
    public function data_entrega_must_be_after_today()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'descricao' => 'Compra de material',
            'valor' => 100.50,
            'data_entrega' => now()->subDays(1)->format('Y-m-d'),
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Data de entrega deve ser no futuro.', $validator->errors()->first('data_entrega'));
    }

    /** @test */
    public function urgencia_is_optional()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'descricao' => 'Compra de material',
            'valor' => 100.50,
            'data_entrega' => now()->addDays(5)->format('Y-m-d'),
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function urgencia_must_be_valid_value()
    {
        $data = [
            'suprimento_id' => $this->suprimento->id,
            'descricao' => 'Compra de material',
            'valor' => 100.50,
            'data_entrega' => now()->addDays(5)->format('Y-m-d'),
            'urgencia' => 'invalida',
        ];

        $request = new StoreDodRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Urgência inválida. Use: normal ou urgente.', $validator->errors()->first('urgencia'));
    }

    /** @test */
    public function urgencia_accepts_normal_and_urgente()
    {
        $validValues = ['normal', 'urgente'];

        foreach ($validValues as $value) {
            $data = [
                'suprimento_id' => $this->suprimento->id,
                'descricao' => 'Compra de material',
                'valor' => 100.50,
                'data_entrega' => now()->addDays(5)->format('Y-m-d'),
                'urgencia' => $value,
            ];

            $request = new StoreDodRequest();
            $validator = Validator::make($data, $request->rules(), $request->messages());

            $this->assertTrue($validator->passes(), "Urgência '{$value}' deveria ser válida.");
        }
    }
}
