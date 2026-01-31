<?php

namespace Tests\Feature\Requests\Dod\Compra;

use App\Http\Requests\Dod\Compra\UpdateDodCompraRequest;
use App\Models\Dod;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

/**
 * Testes para UpdateDodCompraRequest
 * 
 * Testa:
 * - Autorização (can manageCompra)
 * - Mesmas validações que StoreDodCompraRequest
 * - Data não futura, fornecedor, valor
 */
class UpdateDodCompraRequestTest extends TestCase
{
    use RefreshDatabase;

    protected User $gestor;
    protected User $admin;
    protected Dod $dod;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gestor = User::factory()->create(['role' => 'gestor']);
        $this->admin = User::factory()->create(['role' => 'admin']);
        
        $suprimento = Suprimento::factory()->create();

        $this->dod = Dod::factory()->create([
            'suprimento_id' => $suprimento->id,
            'status' => 'comprado',
        ]);
    }

    /** @test */
    public function admin_can_update_compra()
    {
        $request = new UpdateDodCompraRequest();
        $request->setUserResolver(fn() => $this->admin);
        $request->setRouteResolver(fn() => $this->createMockRoute($this->dod));

        $this->assertTrue($request->authorize());
    }

    /** @test */
    public function gestor_can_update_compra()
    {
        $request = new UpdateDodCompraRequest();
        $request->setUserResolver(fn() => $this->gestor);
        $request->setRouteResolver(fn() => $this->createMockRoute($this->dod));

        $this->assertTrue($request->authorize());
    }

    /** @test */
    public function validation_passes_with_valid_data()
    {
        $data = [
            'valor_real' => 250.75,
            'data_compra' => now()->subDays(2)->format('Y-m-d'),
            'fornecedor' => 'Fornecedor XYZ',
            'nota_fiscal' => 'NF-789',
            'observacoes' => 'Atualização de dados da compra',
        ];

        $request = new UpdateDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function all_fields_are_required_except_optionals()
    {
        $data = [];

        $request = new UpdateDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('valor_real', $validator->errors()->toArray());
        $this->assertArrayHasKey('data_compra', $validator->errors()->toArray());
        $this->assertArrayHasKey('fornecedor', $validator->errors()->toArray());
    }

    /** @test */
    public function valor_real_must_be_positive()
    {
        $data = [
            'valor_real' => 0.00,
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Fornecedor XYZ',
        ];

        $request = new UpdateDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Valor deve ser maior que 0,01.', $validator->errors()->first('valor_real'));
    }

    /** @test */
    public function data_compra_cannot_be_in_future()
    {
        $data = [
            'valor_real' => 250.75,
            'data_compra' => now()->addDays(5)->format('Y-m-d'),
            'fornecedor' => 'Fornecedor XYZ',
        ];

        $request = new UpdateDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertFalse($validator->passes());
        $this->assertEquals('Data de compra não pode ser no futuro.', $validator->errors()->first('data_compra'));
    }

    /** @test */
    public function nota_fiscal_and_observacoes_are_optional()
    {
        $data = [
            'valor_real' => 250.75,
            'data_compra' => now()->format('Y-m-d'),
            'fornecedor' => 'Fornecedor XYZ',
        ];

        $request = new UpdateDodCompraRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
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
