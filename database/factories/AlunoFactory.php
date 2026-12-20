<?php

namespace Database\Factories;

use App\Models\Aluno;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Aluno>
 */
class AlunoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'matricula' => fake()->unique()->numerify('2026######'),
            'nome' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'data_nascimento' => fake()->dateTimeBetween('-18 years', '-6 years'),
            'telefone' => fake()->optional()->numerify('(79) 9####-####'),
            'ativo' => true,
        ];
    }
}
