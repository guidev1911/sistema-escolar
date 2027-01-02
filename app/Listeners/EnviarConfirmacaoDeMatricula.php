<?php

namespace App\Listeners;

use App\Events\MatriculaRealizada;
use App\Mail\MatriculaConfirmada;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class EnviarConfirmacaoDeMatricula implements ShouldQueue
{
    public int $tries = 3;

    public function handle(MatriculaRealizada $event): void
    {
        Mail::to($event->aluno->email)
            ->send(new MatriculaConfirmada($event->aluno, $event->turma));
    }
}