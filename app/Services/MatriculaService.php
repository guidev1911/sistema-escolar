<?php

namespace App\Services;

use App\Events\MatriculaRealizada;
use App\Exceptions\MatriculaException;
use App\Models\Aluno;
use App\Models\Turma;
use Illuminate\Support\Facades\DB;

class MatriculaService
{
    public function matricular(Aluno $aluno, Turma $turma): void
    {
        DB::transaction(function () use ($aluno, $turma) {
            $turma = Turma::lockForUpdate()->findOrFail($turma->id);

            if (! $aluno->ativo) {
                throw MatriculaException::alunoInativo();
            }

            if ($turma->alunos()->wherePivot('aluno_id', $aluno->id)->exists()) {
                throw MatriculaException::jaMatriculado();
            }

            if ($turma->alunos()->count() >= $turma->vagas) {
                throw MatriculaException::turmaLotada();
            }

            $turma->alunos()->attach($aluno->id);
        });

        MatriculaRealizada::dispatch($aluno, $turma);
    }

    public function cancelar(Aluno $aluno, Turma $turma): void
    {
        $turma->alunos()->detach($aluno->id);
    }
}