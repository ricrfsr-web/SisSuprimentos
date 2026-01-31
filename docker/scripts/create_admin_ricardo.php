<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Check if user already exists
$existing = User::where('email', 'ricardo.ramos@unila.edu.br')->first();
if ($existing) {
    echo "User already exists: {$existing->id} | {$existing->email}\n";
    exit(0);
}

// Create admin user
$user = User::create([
    'name' => 'Ricardo Ramos',
    'email' => 'ricardo.ramos@unila.edu.br',
    'password' => Hash::make('teste123'),
    'role' => 'admin',
    'lotacao' => 'ADMIN',
    'full_name' => 'Ricardo Ramos',
    'alias' => 'Ricardo Ramos',
]);

echo "Admin user created successfully.\n";

echo "User ID: {$user->id}\n";
echo "Email: {$user->email}\n";
echo "Password: teste123\n";
echo "Role: {$user->role}\n";
