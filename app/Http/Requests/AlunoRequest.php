<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlunoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['ativo' => $this->boolean('ativo')]);
    }

    public function rules(): array
    {
        $aluno = $this->route('aluno');

        return [
            'matricula' => ['required', 'string', 'max:20', Rule::unique('alunos')->ignore($aluno)],
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('alunos')->ignore($aluno)],
            'data_nascimento' => ['required', 'date', 'before:today'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'ativo' => ['boolean'],
        ];
    }
}