<x-layout titulo="Alunos">
    <h1>Alunos</h1>
    @can('create', \App\Models\Aluno::class)
        <a href="{{ route('alunos.create') }}" role="button">Novo aluno</a>
    @endcan

    <table>
        <thead>
            <tr><th>Matrícula</th><th>Nome</th><th>E-mail</th><th>Ativo</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($alunos as $aluno)
            <tr>
                <td>{{ $aluno->matricula }}</td>
                <td><a href="{{ route('alunos.show', $aluno) }}">{{ $aluno->nome }}</a></td>
                <td>{{ $aluno->email }}</td>
                <td>{{ $aluno->ativo ? 'Sim' : 'Não' }}</td>
                <td>
                    @can('update', $aluno)
                        <a href="{{ route('alunos.edit', $aluno) }}">Editar</a>
                    @endcan

                    @can('delete', $aluno)
                        <form action="{{ route('alunos.destroy', $aluno) }}" method="POST" style="display:inline"
                            onsubmit="return confirm('Remover este aluno?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary">Excluir</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Nenhum aluno cadastrado.</td></tr>
        @endforelse
        </tbody>
    </table>
</x-layout>