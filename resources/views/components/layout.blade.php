@props(['titulo' => 'Sistema Escolar'])
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titulo }} - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css">
</head>
<body>
<main class="container">
    <nav>
        <ul><li><strong>{{ config('app.name') }}</strong></li></ul>
        <ul>
            @auth
                @can('viewAny', \App\Models\Aluno::class)
                    <li><a href="{{ route('alunos.index') }}">Alunos</a></li>
                @endcan
                @can('viewAny', \App\Models\Turma::class)
                    <li><a href="{{ route('turmas.index') }}">Turmas</a></li>
                @endcan
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="secondary outline">Sair ({{ auth()->user()->name }})</button>
                    </form>
                </li>
            @endauth
        </ul>
    </nav>

    @if (session('sucesso'))
        <article>{{ session('sucesso') }}</article>
    @endif

    {{ $slot }}
</main>
</body>
</html>