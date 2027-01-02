<?php

namespace App\Listeners;

use App\Events\NotaLancada;
use Illuminate\Support\Facades\Log;

class RegistrarNotaNoLog
{
    public function handle(NotaLancada $event): void
    {
        $nota = $event->nota;

        Log::info('Nota lançada', [
            'aluno_id' => $nota->aluno_id,
            'turma_id' => $nota->turma_id,
            'avaliacao' => $nota->avaliacao,
            'valor' => $nota->valor,
        ]);
    }
}