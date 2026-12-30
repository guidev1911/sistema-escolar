<?php

namespace App\Enums;

enum Situacao: string
{
    case Aprovado = 'aprovado';
    case Recuperacao = 'recuperacao';
    case Reprovado = 'reprovado';
    case SemNotas = 'sem_notas';

    public static function daMedia(?float $media): self
    {
        return match (true) {
            $media === null => self::SemNotas,
            $media >= 7 => self::Aprovado,
            $media >= 5 => self::Recuperacao,
            default => self::Reprovado,
        };
    }

    public function rotulo(): string
    {
        return match ($this) {
            self::Aprovado => 'Aprovado',
            self::Recuperacao => 'Recuperação',
            self::Reprovado => 'Reprovado',
            self::SemNotas => 'Sem notas',
        };
    }
}