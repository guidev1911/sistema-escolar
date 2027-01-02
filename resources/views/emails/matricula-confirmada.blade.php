<p>Olá, {{ $aluno->nome }}!</p>

<p>
    Sua matrícula na turma de <strong>{{ $turma->disciplina->nome }}</strong>
    ({{ $turma->ano }}/{{ $turma->semestre }}) foi confirmada.
</p>

<p>Professor: {{ $turma->professor->nome }}</p>