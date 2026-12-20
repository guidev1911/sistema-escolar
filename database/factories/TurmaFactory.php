<?php

namespace Database\Factories;

use App\Models\Turma;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Disciplina;
use App\Models\Professor;

/**
 * @extends Factory<Turma>
 */
class TurmaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'disciplina_id' => Disciplina::factory(),
            'professor_id' => Professor::factory(),
            'ano' => 2026,
            'semestre' => fake()->numberBetween(1, 2),
            'vagas' => 30,
        ];
    }
}
