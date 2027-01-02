<?php

namespace App\Services;

use App\Exceptions\NotaException;
use App\Models\Aluno;
use App\Models\Nota;
use App\Models\Turma;
use Illuminate\Support\Collection;
use App\Events\NotaLancada;

class NotaService
{
    public function lancar(Aluno $aluno, Turma $turma, string $avaliacao, float $valor): Nota
    {
        if (! $turma->alunos()->wherePivot('aluno_id', $aluno->id)->exists()) {
            throw NotaException::alunoNaoMatriculado();
        }

        return Nota::updateOrCreate(
            ['aluno_id' => $aluno->id, 'turma_id' => $turma->id, 'avaliacao' => trim($avaliacao)],
            ['valor' => $valor],
        );

        NotaLancada::dispatch($nota);

        return $nota;
    }

    /** @return Collection<int, float> média por aluno_id */
    public function mediasDaTurma(Turma $turma): Collection
    {
        return Nota::where('turma_id', $turma->id)
            ->selectRaw('aluno_id, avg(valor) as media')
            ->groupBy('aluno_id')
            ->pluck('media', 'aluno_id')
            ->map(fn ($media) => round((float) $media, 2));
    }
}