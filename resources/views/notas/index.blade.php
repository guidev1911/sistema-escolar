<x-layout :titulo="'Notas - ' . $turma->disciplina->nome">
    <h1>Notas: {{ $turma->disciplina->nome }} ({{ $turma->ano }}/{{ $turma->semestre }})</h1>

    <h2>Lançar nota</h2>
    <form action="{{ route('turmas.notas.store', $turma) }}" method="POST">
        @csrf

        <select name="aluno_id" required>
            <option value="">Aluno...</option>
            @foreach ($turma->alunos as $aluno)
                <option value="{{ $aluno->id }}" @selected(old('aluno_id') == $aluno->id)>
                    {{ $aluno->nome }}
                </option>
            @endforeach
        </select>
        @error('aluno_id')<small>{{ $message }}</small>@enderror

        <input type="text" name="avaliacao" placeholder="Avaliação (ex.: P1)"
               value="{{ old('avaliacao') }}" required>
        @error('avaliacao')<small>{{ $message }}</small>@enderror

        <input type="number" name="valor" step="0.1" min="0" max="10"
               placeholder="Nota (0 a 10)" value="{{ old('valor') }}" required>
        @error('valor')<small>{{ $message }}</small>@enderror

        <button type="submit">Lançar</button>
    </form>

    <h2>Notas e médias</h2>
    <table>
        <thead>
            <tr><th>Aluno</th><th>Notas</th><th>Média</th><th>Situação</th></tr>
        </thead>
        <tbody>
        @foreach ($turma->alunos as $aluno)
            @php $media = $medias[$aluno->id] ?? null; @endphp
            <tr>
                <td>{{ $aluno->nome }}</td>
                <td>
                    @foreach ($notas[$aluno->id] ?? [] as $nota)
                        {{ $nota->avaliacao }}: {{ number_format($nota->valor, 1, ',', '.') }}
                        <form action="{{ route('notas.destroy', $nota) }}" method="POST" style="display:inline"
                              onsubmit="return confirm('Remover esta nota?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary outline">×</button>
                        </form>
                        <br>
                    @endforeach
                </td>
                <td>{{ $media !== null ? number_format($media, 2, ',', '.') : '—' }}</td>
                <td>{{ \App\Enums\Situacao::daMedia($media)->rotulo() }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('turmas.show', $turma) }}">Voltar</a>
</x-layout>