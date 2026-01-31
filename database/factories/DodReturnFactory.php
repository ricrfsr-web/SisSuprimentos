<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\DodReturn;
use App\Models\Dod;
use App\Models\User;

class DodReturnFactory extends Factory
{
    protected $model = DodReturn::class;

    public function definition()
    {
        $user = User::inRandomOrder()->first() ?? User::factory()->create(['role' => 'gestor']);
        $dod = Dod::inRandomOrder()->first() ?? Dod::factory()->create();

        return [
            'dod_id' => $dod->id,
            'user_id' => $user->id,
            'from_role' => $user->role,
            'to_role' => 'demandante',
            'observacao' => $this->faker->sentence(8),
        ];
    }
}
