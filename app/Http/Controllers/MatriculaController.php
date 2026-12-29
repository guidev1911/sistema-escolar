<?php

namespace App\Http\Controllers;

use App\Exceptions\MatriculaException;
use App\Models\Aluno;
use App\Models\Turma;
use App\Services\MatriculaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MatriculaController extends Controller
{
    public function store(Request $request, Turma $turma, MatriculaService $service)
    {
        Gate::authorize('matricular', $turma);

        $dados = $request->validate([
            'aluno_id' => ['required', 'exists:alunos,id'],
        ]);

        $aluno = Aluno::findOrFail($dados['aluno_id']);

        try {
            $service->matricular($aluno, $turma);
        } catch (MatriculaException $e) {
            return back()->withErrors(['aluno_id' => $e->getMessage()]);
        }

        return back()->with('sucesso', "{$aluno->nome} matriculado(a).");
    }

    public function destroy(Turma $turma, Aluno $aluno, MatriculaService $service)
    {
        Gate::authorize('matricular', $turma);

        $service->cancelar($aluno, $turma);

        return back()->with('sucesso', 'Matrícula cancelada.');
    }
}