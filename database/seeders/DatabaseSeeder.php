<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Aluno;
use App\Models\Nota;
use App\Models\Turma;
use App\Enums\Papel;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@escola.test',
            'password' => 'password',
            'papel' => Papel::Admin,
        ]);

        $professorUser = User::create([
            'name' => 'Professor Teste',
            'email' => 'professor@escola.test',
            'password' => 'password',
            'papel' => Papel::Professor,
        ]);

        User::create([
            'name' => 'Aluno Teste',
            'email' => 'aluno@escola.test',
            'password' => 'password',
            'papel' => Papel::Aluno,
        ]);

        $alunos = Aluno::factory(20)->create();
        $turmas = Turma::factory(5)->create();

        $turmas->first()->professor->update(['user_id' => $professorUser->id]);

        foreach ($turmas as $turma) {
            $matriculados = $alunos->random(8);
            $turma->alunos()->attach($matriculados->pluck('id'));

            foreach ($matriculados as $aluno) {
                foreach (['P1', 'P2'] as $avaliacao) {
                    Nota::create([
                        'aluno_id' => $aluno->id,
                        'turma_id' => $turma->id,
                        'avaliacao' => $avaliacao,
                        'valor' => fake()->randomFloat(1, 2, 10),
                    ]);
                }
            }
        }
    }
}   