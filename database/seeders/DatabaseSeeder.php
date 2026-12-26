<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Aluno;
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

        User::create([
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

        foreach ($turmas as $turma) {
            $turma->alunos()->attach($alunos->random(8)->pluck('id'));
        }
    }
}
