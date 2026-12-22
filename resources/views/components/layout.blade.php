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
        <ul><li><a href="{{ route('alunos.index') }}">Alunos</a></li></ul>
    </nav>

    @if (session('sucesso'))
        <article>{{ session('sucesso') }}</article>
    @endif

    {{ $slot }}
</main>
</body>
</html>