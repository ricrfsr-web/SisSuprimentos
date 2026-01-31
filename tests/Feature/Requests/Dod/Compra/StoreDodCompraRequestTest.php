<?php

namespace Tests\Feature\Requests\Dod\Compra;

use App\Http\Requests\Dod\Compra\StoreDodCompraRequest;
use App\Models\Dod;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

/**
 * Testes para StoreDodCompraRequest
 * 
 * Testa:
 * - Autorização (can manageCompra)
 * - Validação de valor real obrigatório
 * - Validação de data de compra não futura
 * - Validação de fornecedor obrigatório
 * - Mensagens de erro em português
 */
class StoreDodCompraRequestTest extends TestCase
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
            'status' => 'comprado',
        ]);
    }

    /** @test */
    public function gestor_can_manage_compra()
    {
        $request = new StoreDodCompraRequest();
        $request->setUserResolver(fn() => $this->gestor);
        $request->setRouteResolver(fn() => $this->createMockRoute($this->dod));

        $this->assertTrue($request->authorize());
    }

    /** @test */
    public function validation_passes_with_valid_data()
    {
        $data = [
            'valor_real' => 150.50,
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
            'nota_fiscal' => '123456',
            'observacoes' => 'Compra realizada com sucesso',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function valor_real_is_required()
    {
        $data = [
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor da compra obrigatório.', $validator->errors()->first('valor_real'));
    }

    /** @test */
    public function valor_real_must_be_numeric()
    {
        $data = [
            'valor_real' => 'texto',
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor deve ser numérico.', $validator->errors()->first('valor_real'));
    }

    /** @test */
    public function valor_real_must_be_at_least_0_01()
    {
        $data = [
            'valor_real' => 0.00,
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor deve ser maior que 0,01.', $validator->errors()->first('valor_real'));
    }

    /** @test */
    public function valor_real_cannot_exceed_999999_99()
    {
        $data = [
            'valor_real' => 1000000.00,
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor não pode exceder 999.999,99.', $validator->errors()->first('valor_real'));
    }

    /** @test */
    public function data_compra_is_required()
    {
        $data = [
            'valor_real' => 150.50,
            'fornecedor' => 'Empresa ABC Ltda',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Data de compra obrigatória.', $validator->errors()->first('data_compra'));
    }

    /** @test */
    public function data_compra_must_be_valid_date()
    {
        $data = [
            'valor_real' => 150.50,
            'data_compra' => 'invalid-date',
            'fornecedor' => 'Empresa ABC Ltda',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Data de compra inválida.', $validator->errors()->first('data_compra'));
    }

    /** @test */
    public function data_compra_accepts_today()
    {
        $data = [
            'valor_real' => 150.50,
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function data_compra_accepts_past_date()
    {
        $data = [
            'valor_real' => 150.50,
            'data_compra' => now()->subDays(5)->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function data_compra_cannot_be_in_future()
    {
        $data = [
            'valor_real' => 150.50,
            'data_compra' => now()->addDays(1)->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Data de compra não pode ser no futuro.', $validator->errors()->first('data_compra'));
    }

    /** @test */
    public function fornecedor_is_required()
    {
        $data = [
            'valor_real' => 150.50,
            'data_compra' => now()->format('Y-m-d'),
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Fornecedor obrigatório.', $validator->errors()->first('fornecedor'));
    }

    /** @test */
    public function fornecedor_cannot_exceed_255_characters()
    {
        $data = [
            'valor_real' => 150.50,
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => str_repeat('a', 256),
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Nome do fornecedor não pode exceder 255 caracteres.', $validator->errors()->first('fornecedor'));
    }

    /** @test */
    public function nota_fiscal_is_optional()
    {
        $data = [
            'valor_real' => 150.50,
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function nota_fiscal_cannot_exceed_100_characters()
    {
        $data = [
            'valor_real' => 150.50,
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
            'nota_fiscal' => str_repeat('a', 101),
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Número da nota fiscal não pode exceder 100 caracteres.', $validator->errors()->first('nota_fiscal'));
    }

    /** @test */
    public function observacoes_is_optional()
    {
        $data = [
            'valor_real' => 150.50,
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function observacoes_cannot_exceed_500_characters()
    {
        $data = [
            'valor_real' => 150.50,
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Empresa ABC Ltda',
            'observacoes' => str_repeat('a', 501),
        ];

        $request = new StoreDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Observações não podem exceder 500 caracteres.', $validator->errors()->first('observacoes'));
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
