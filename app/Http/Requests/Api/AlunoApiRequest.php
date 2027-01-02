<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlunoApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $aluno = $this->route('aluno');
        $obrigatorio = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'matricula' => [$obrigatorio, 'string', 'max:20', Rule::unique('alunos')->ignore($aluno)],
            'nome' => [$obrigatorio, 'string', 'max:255'],
            'email' => [$obrigatorio, 'email', 'max:255', Rule::unique('alunos')->ignore($aluno)],
            'data_nascimento' => [$obrigatorio, 'date', 'before:today'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'ativo' => ['sometimes', 'boolean'],
        ];
    }
}