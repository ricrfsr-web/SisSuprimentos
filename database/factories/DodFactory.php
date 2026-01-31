<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\User;

class DodFactory extends Factory
{
    protected $model = Dod::class;

    public function definition()
    {
        $user = User::inRandomOrder()->first() ?? User::factory()->create();
        return [
            'user_id' => $user->id,
            'suprimento_id' => null,
            'status' => 'em_analise',
            'objeto' => $this->faker->sentence(6),
            'justificativa' => $this->faker->paragraph(2),
        ];
    }
}
