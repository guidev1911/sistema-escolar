<?php

namespace App\Exceptions;

use RuntimeException;

class NotaException extends RuntimeException
{
    public static function alunoNaoMatriculado(): self
    {
        return new self('O aluno não está matriculado nesta turma.');
    }
}