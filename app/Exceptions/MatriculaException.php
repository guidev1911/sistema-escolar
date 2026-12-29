<?php

namespace App\Exceptions;

use RuntimeException;

class MatriculaException extends RuntimeException
{
    public static function alunoInativo(): self
    {
        return new self('O aluno está inativo.');
    }

    public static function jaMatriculado(): self
    {
        return new self('O aluno já está matriculado nesta turma.');
    }

    public static function turmaLotada(): self
    {
        return new self('A turma não tem mais vagas.');
    }
}