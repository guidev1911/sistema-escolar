<?php

namespace App\Enums;

enum Papel: string
{
    case Admin = 'admin';
    case Professor = 'professor';
    case Aluno = 'aluno';
}