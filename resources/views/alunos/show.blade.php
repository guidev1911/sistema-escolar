<x-layout :titulo="$aluno->nome">
    <h1>{{ $aluno->nome }}</h1>
    <p>
        Matrícula: {{ $aluno->matricula }}<br>
        E-mail: {{ $aluno->email }}<br>
        Nascimento: {{ $aluno->data_nascimento->format('d/m/Y') }}<br>
        Telefone: {{ $aluno->telefone ?? '—' }}
    </p>

    <h2>Turmas</h2>
    <ul>
        @forelse ($aluno->turmas as $turma)
            <li>{{ $turma->disciplina->nome }} ({{ $turma->ano }}/{{ $turma->semestre }}) — {{ $turma->pivot->status }}</li>
        @empty
            <li>Sem matrículas.</li>
        @endforelse
    </ul>

    <a href="{{ route('alunos.index') }}">Voltar</a>
</x-layout>