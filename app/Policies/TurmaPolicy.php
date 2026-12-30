<?php

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Turma;
use App\Models\User;

class TurmaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->temPapel(Papel::Admin, Papel::Professor);
    }

    public function view(User $user, Turma $turma): bool
    {
        return $user->temPapel(Papel::Admin, Papel::Professor);
    }

    public function matricular(User $user, Turma $turma): bool
    {
        return $user->temPapel(Papel::Admin);
    }

    public function lancarNotas(User $user, Turma $turma): bool
    {
        if ($user->temPapel(Papel::Admin)) {
            return true;
        }

        return $user->temPapel(Papel::Professor)
            && $turma->professor->user_id === $user->id;
    }
}