<?php

namespace Database\Factories;

use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SuprimentoFactory extends Factory
{
    protected $model = Suprimento::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'processo_mae' => fake()->numerify('###.###/####-##'),
            'valor_total' => fake()->randomFloat(2, 1000, 100000),
            'data_inicio' => fake()->dateTimeBetween('-30 days', 'now'),
            'data_fim' => fake()->dateTimeBetween('+1 month', '+2 months'),
            'status' => fake()->randomElement(['novo', 'em_execucao', 'prestacao_contas', 'aguardando_julgamento', 'finalizado']),
        ];
    }

    public function novo(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'novo',
        ]);
    }

    public function emExecucao(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'em_execucao',
        ]);
    }

    public function prestacaoContas(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'prestacao_contas',
        ]);
    }

    public function finalizado(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'finalizado',
        ]);
    }
}
