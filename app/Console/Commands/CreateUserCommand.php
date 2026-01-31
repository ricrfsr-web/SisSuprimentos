<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateUserCommand extends Command
{
    protected $signature = 'users:create 
                            {email : Email do usuário}
                            {name : Nome completo do usuário}
                            {role : Role do usuário (suprido, gestor, etc)}
                            {password : Senha do usuário}';

    protected $description = 'Cria um novo usuário com role especificado';

    public function handle()
    {
        $email = $this->argument('email');
        $name = $this->argument('name');
        $role = $this->argument('role');
        $password = $this->argument('password');

        // Check if user already exists
        if (User::where('email', $email)->exists()) {
            $this->error("Usuário com email {$email} já existe.");
            return 1;
        }

        // Validate role
        $validRoles = ['suprido', 'gestor', 'ordenador', 'conformidade', 'demandante', 'admin', 'user'];
        if (!in_array($role, $validRoles)) {
            $this->error("Role '{$role}' inválido.");
            $this->info("Roles disponíveis: " . implode(', ', $validRoles));
            return 1;
        }

        // Create user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
            'lotacao' => 'UNILA',
            'full_name' => $name,
            'alias' => $name,
        ]);

        $this->info("✓ Usuário criado com sucesso!");
        $this->table(
            ['Campo', 'Valor'],
            [
                ['ID', $user->id],
                ['Email', $user->email],
                ['Nome', $user->name],
                ['Role', $user->role],
            ]
        );

        return 0;
    }
}
