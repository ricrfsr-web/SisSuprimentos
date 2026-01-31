<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\Auth\RegistrationController;
use Illuminate\Http\Request;
use App\Models\RegistrationToken;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

// Clean env
\DB::table('registration_tokens')->truncate();
\DB::table('users')->where('email', 'manual.admin@unila.test')->delete();

// 1) Request a token for existing mocked external user (manual.admin@unila.test)
$req = Request::create('/register/request', 'POST', ['email' => 'manual.admin@unila.test']);
$ctrl = new RegistrationController();
$response = $ctrl->requestToken($req);

// 2) Fetch token from DB
$rt = RegistrationToken::where('email', 'manual.admin@unila.test')->first();
if (! $rt) {
    echo "Token não criado\n";
    exit(1);
}
$token = $rt->token;

// 3) Confirm token (render confirm view)
$viewResp = $ctrl->confirmToken($token);
echo "Confirm token view ok: \n";
// try show a short part of the view content
if ($viewResp instanceof Illuminate\Contracts\View\View) {
    echo 'View rendered OK for token: ' . $token . PHP_EOL;
}

// 4) Submit registration form (POST) to create user
$postRequest = Request::create('/register/confirm/' . $token, 'POST', [
    'password' => 'meuSenha1',
    'password_confirmation' => 'meuSenha1',
    'full_name' => 'Manual Admin',
    'alias' => 'Manual Admin',
    'cpf' => '11111111111',
    'siape' => '111111',
    'lotacao_local' => 'ADMIN_LOCAL',
    'lotacao_macro' => 'ADMIN_MACRO',
    'profiles' => ['admin'],
]);

$registerResp = $ctrl->register($postRequest, $token);

// Check user created
$user = User::where('email', 'manual.admin@unila.test')->first();
if ($user) {
    echo "User created: {$user->id} | {$user->name} | {$user->email} | role: {$user->role}\n";
    $profiles = $user->profiles()->pluck('slug')->toArray();
    echo "Attached profiles: " . json_encode($profiles) . PHP_EOL;
} else {
    echo "User not created\n";
}

// Check token deleted
$rt2 = RegistrationToken::where('token', $token)->first();
if ($rt2) {
    echo "Token still exists!!!\n";
} else {
    echo "Token removed after registration\n";
}
