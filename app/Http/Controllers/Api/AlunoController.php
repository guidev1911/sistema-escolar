<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AlunoApiRequest;
use App\Http\Resources\AlunoResource;
use App\Models\Aluno;
use Illuminate\Support\Facades\Gate;

class AlunoController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Aluno::class);

        return AlunoResource::collection(Aluno::orderBy('nome')->paginate(10));
    }

    public function store(AlunoApiRequest $request)
    {
        Gate::authorize('create', Aluno::class);

        $aluno = Aluno::create($request->validated() + ['ativo' => true]);

        return new AlunoResource($aluno);
    }

    public function show(Aluno $aluno)
    {
        Gate::authorize('view', $aluno);

        return new AlunoResource($aluno->load('turmas.disciplina'));
    }

    public function update(AlunoApiRequest $request, Aluno $aluno)
    {
        Gate::authorize('update', $aluno);

        $aluno->update($request->validated());

        return new AlunoResource($aluno);
    }

    public function destroy(Aluno $aluno)
    {
        Gate::authorize('delete', $aluno);

        $aluno->delete();

        return response()->noContent();
    }
}