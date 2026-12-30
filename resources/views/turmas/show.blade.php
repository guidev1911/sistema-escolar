<x-layout :titulo="$turma->disciplina->nome">
    <h1>{{ $turma->disciplina->nome }} ({{ $turma->ano }}/{{ $turma->semestre }})</h1>
    <p>
        Professor: {{ $turma->professor->nome }}<br>
        Vagas: {{ $turma->alunos->count() }} / {{ $turma->vagas }}
    </p>
    @can('lancarNotas', $turma)
        <p><a href="{{ route('turmas.notas.index', $turma) }}" role="button">Notas e médias</a></p>
    @endcan

    @can('matricular', $turma)
        <h2>Matricular aluno</h2>
        <form action="{{ route('turmas.matriculas.store', $turma) }}" method="POST">
            @csrf
            <select name="aluno_id" required @error('aluno_id') aria-invalid="true" @enderror>
                <option value="">Selecione...</option>
                @foreach ($disponiveis as $aluno)
                    <option value="{{ $aluno->id }}">{{ $aluno->nome }} ({{ $aluno->matricula }})</option>
                @endforeach
            </select>
            @error('aluno_id')<small>{{ $message }}</small>@enderror
            <button type="submit">Matricular</button>
        </form>
    @endcan

    <h2>Alunos matriculados</h2>
    <table>
        <thead><tr><th>Matrícula</th><th>Nome</th><th></th></tr></thead>
        <tbody>
        @forelse ($turma->alunos as $aluno)
            <tr>
                <td>{{ $aluno->matricula }}</td>
                <td>{{ $aluno->nome }}</td>
                <td>
                    @can('matricular', $turma)
                        <form action="{{ route('turmas.matriculas.destroy', [$turma, $aluno]) }}" method="POST"
                              onsubmit="return confirm('Cancelar a matrícula?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary">Cancelar</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="3">Nenhum aluno matriculado.</td></tr>
        @endforelse
        </tbody>
    </table>

    <a href="{{ route('turmas.index') }}">Voltar</a>
</x-layout>