<x-layout titulo="Editar aluno">
    <h1>Editar aluno</h1>
    <form action="{{ route('alunos.update', $aluno) }}" method="POST">
        @csrf
        @method('PUT')
        @include('alunos._form')
    </form>
</x-layout>