<?php

namespace Database\Factories;

use App\Models\PrestacaoContas;
use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PrestacaoContasFactory extends Factory
{
    protected $model = PrestacaoContas::class;

    public function definition(): array
    {
        return [
            'suprimento_id' => Suprimento::factory(),
            'valor_total' => fake()->randomFloat(2, 1000, 100000),
            'status' => fake()->randomElement(['aguardando_conformidade', 'aguardando_aprovacao', 'aprovado', 'retorno_suprido', 'rejeitado']),
        ];
    }

    public function aguardandoConformidade(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'aguardando_conformidade',
        ]);
    }

    public function aguardandoAprovacao(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'aguardando_aprovacao',
        ]);
    }

    public function aprovado(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'aprovado',
        ]);
    }
}
