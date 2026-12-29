<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Turma;
use Illuminate\Support\Facades\Gate;

class TurmaController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Turma::class);

        $turmas = Turma::with(['disciplina', 'professor'])
            ->withCount('alunos')
            ->orderBy('ano', 'desc')
            ->orderBy('semestre', 'desc')
            ->get();

        return view('turmas.index', compact('turmas'));
    }

    public function show(Turma $turma)
    {
        Gate::authorize('view', $turma);

        $turma->load(['disciplina', 'professor', 'alunos' => fn ($q) => $q->orderBy('nome')]);

        $disponiveis = Aluno::where('ativo', true)
            ->whereDoesntHave('turmas', fn ($q) => $q->where('turmas.id', $turma->id))
            ->orderBy('nome')
            ->get();

        return view('turmas.show', compact('turma', 'disponiveis'));
    }
}