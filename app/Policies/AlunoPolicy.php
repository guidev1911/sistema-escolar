<?php

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Aluno;
use App\Models\User;

class AlunoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->temPapel(Papel::Admin, Papel::Professor);
    }

    public function view(User $user, Aluno $aluno): bool
    {
        return $user->temPapel(Papel::Admin, Papel::Professor);
    }

    public function create(User $user): bool
    {
        return $user->temPapel(Papel::Admin);
    }

    public function update(User $user, Aluno $aluno): bool
    {
        return $user->temPapel(Papel::Admin);
    }

    public function delete(User $user, Aluno $aluno): bool
    {
        return $user->temPapel(Papel::Admin);
    }
}