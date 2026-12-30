<?php

namespace App\Http\Controllers;

use App\Exceptions\NotaException;
use App\Models\Aluno;
use App\Models\Nota;
use App\Models\Turma;
use App\Services\NotaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class NotaController extends Controller
{
    public function index(Turma $turma, NotaService $service)
    {
        Gate::authorize('lancarNotas', $turma);

        $turma->load(['disciplina', 'alunos' => fn ($q) => $q->orderBy('nome')]);

        $notas = Nota::where('turma_id', $turma->id)
            ->orderBy('avaliacao')
            ->get()
            ->groupBy('aluno_id');

        $medias = $service->mediasDaTurma($turma);

        return view('notas.index', compact('turma', 'notas', 'medias'));
    }

    public function store(Request $request, Turma $turma, NotaService $service)
    {
        Gate::authorize('lancarNotas', $turma);

        $dados = $request->validate([
            'aluno_id' => ['required', 'exists:alunos,id'],
            'avaliacao' => ['required', 'string', 'max:50'],
            'valor' => ['required', 'numeric', 'between:0,10'],
        ]);

        try {
            $service->lancar(
                Aluno::findOrFail($dados['aluno_id']),
                $turma,
                $dados['avaliacao'],
                (float) $dados['valor'],
            );
        } catch (NotaException $e) {
            return back()->withErrors(['aluno_id' => $e->getMessage()])->withInput();
        }

        return back()->with('sucesso', 'Nota lançada.');
    }

    public function destroy(Nota $nota)
    {
        Gate::authorize('lancarNotas', $nota->turma);

        $nota->delete();

        return back()->with('sucesso', 'Nota removida.');
    }
}