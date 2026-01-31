<?php
namespace Tests\Feature\Controllers\Auth;

use App\Models\RegistrationToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_sucesso()
    {
        $user = User::factory()->create([
            'role' => 'demandante',
            'active' => true,
            'password' => Hash::make('senha123'),
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'senha123',
        ])
        ->assertRedirect('dods');

        $this->assertAuthenticatedAs($user);
        $this->assertEquals('demandante', session('selected_profile'));
    }

    public function test_login_falha_usuario_inativo()
    {
        $user = User::factory()->create([
            'role' => 'demandante',
            'active' => false,
            'password' => Hash::make('senha123'),
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'senha123',
        ])
        ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_invalida_sessao()
    {
        $user = User::factory()->create(['role' => 'demandante']);
        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_request_token_registro_cria_token()
    {
        $this->post(route('register.request'), ['email' => 'novo@teste.com'])
            ->assertStatus(302)
            ->assertSessionHas('info');

        $this->assertDatabaseHas('registration_tokens', [
            'email' => 'novo@teste.com',
        ]);
    }

    public function test_registro_com_token_cria_usuario_e_autentica()
    {
        // Mocka controlador externo para evitar dependências
        app()->bind(\App\Http\Controllers\ExternalDbController::class, function () {
            return new class {
                public function getUserByEmail($request)
                {
                    return [
                        'full_name' => 'Novo Usuario',
                        'alias' => 'N. Usuario',
                    ];
                }
            };
        });

        $token = RegistrationToken::create([
            'email' => 'novo@teste.com',
            'token' => 'token123',
            'expires_at' => now()->addDay(),
        ]);

        $this->post(route('register.perform', $token->token), [
            'password' => 'senha123',
            'password_confirmation' => 'senha123',
            'full_name' => 'Novo Usuario',
            'alias' => 'N. Usuario',
            'cpf' => null,
            'siape' => null,
            'lotacao_local' => null,
            'lotacao_macro' => null,
        ])
        ->assertRedirect(route('dods.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'novo@teste.com',
            'role' => 'demandante',
        ]);
        $this->assertDatabaseMissing('registration_tokens', ['token' => 'token123']);
    }

    public function test_seleciona_perfil_valido()
    {
        // Profile selection removed - system now uses role directly
        $this->markTestSkipped('Profile selection system removed');
    }
}
