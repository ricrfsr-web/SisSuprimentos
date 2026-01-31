<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ListUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Lista usuários no sistema e indica se usam a senha padrão (teste123)';

    public function handle()
    {
        $users = User::all();
        $rows = $users->map(function ($u) {
            return [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'role' => $u->role,
                'senha' => Hash::check('teste123', $u->password) ? 'teste123' : 'desconhecida',
            ];
        })->toArray();

        $this->table(['ID','Nome','E-mail','Perfil','Senha (determinada)'], $rows);
        return 0;
    }
}
