<x-layout titulo="Novo aluno">
    <h1>Novo aluno</h1>
    <form action="{{ route('alunos.store') }}" method="POST">
        @csrf
        @include('alunos._form', ['aluno' => new \App\Models\Aluno])
    </form>
</x-layout>