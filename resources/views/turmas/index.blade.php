<x-layout titulo="Turmas">
    <h1>Turmas</h1>

    <table>
        <thead>
            <tr><th>Disciplina</th><th>Professor</th><th>Período</th><th>Vagas</th></tr>
        </thead>
        <tbody>
        @forelse ($turmas as $turma)
            <tr>
                <td><a href="{{ route('turmas.show', $turma) }}">{{ $turma->disciplina->nome }}</a></td>
                <td>{{ $turma->professor->nome }}</td>
                <td>{{ $turma->ano }}/{{ $turma->semestre }}</td>
                <td>{{ $turma->alunos_count }} / {{ $turma->vagas }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Nenhuma turma cadastrada.</td></tr>
        @endforelse
        </tbody>
    </table>
</x-layout>