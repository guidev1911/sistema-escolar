<x-layout titulo="Entrar">
    <h1>Entrar</h1>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <label>
            E-mail
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   @error('email') aria-invalid="true" @enderror>
            @error('email')<small>{{ $message }}</small>@enderror
        </label>

        <label>
            Senha
            <input type="password" name="password" required>
        </label>

        <label>
            <input type="checkbox" name="lembrar" value="1">
            Lembrar de mim
        </label>

        <button type="submit">Entrar</button>
    </form>
</x-layout>