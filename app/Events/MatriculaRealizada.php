<?php

namespace App\Events;

use App\Models\Aluno;
use App\Models\Turma;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MatriculaRealizada
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Aluno $aluno,
        public Turma $turma,
    ) {}
}