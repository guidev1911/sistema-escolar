<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Aluno;
use App\Models\Turma;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $alunos = Aluno::factory(20)->create();
        $turmas = Turma::factory(5)->create();

        foreach ($turmas as $turma) {
            $turma->alunos()->attach($alunos->random(8)->pluck('id'));
        }
    }
}
