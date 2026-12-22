@php
    $campos = [
        'matricula' => ['Matrícula', 'text'],
        'nome' => ['Nome', 'text'],
        'email' => ['E-mail', 'email'],
        'data_nascimento' => ['Data de nascimento', 'date'],
        'telefone' => ['Telefone', 'text'],
    ];
@endphp

@foreach ($campos as $nome => [$rotulo, $tipo])
    <label>
        {{ $rotulo }}
        <input type="{{ $tipo }}" name="{{ $nome }}"
               value="{{ old($nome, $nome === 'data_nascimento' ? $aluno->data_nascimento?->format('Y-m-d') : $aluno->$nome) }}"
               @error($nome) aria-invalid="true" @enderror>
        @error($nome)<small>{{ $message }}</small>@enderror
    </label>
@endforeach

<label>
    <input type="checkbox" name="ativo" value="1" @checked(old('ativo', $aluno->ativo ?? true))>
    Ativo
</label>

<button type="submit">Salvar</button>
<a href="{{ route('alunos.index') }}">Cancelar</a>