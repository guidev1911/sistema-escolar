<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlunoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'matricula' => $this->matricula,
            'nome' => $this->nome,
            'email' => $this->email,
            'data_nascimento' => $this->data_nascimento->toDateString(),
            'telefone' => $this->telefone,
            'ativo' => $this->ativo,
            'turmas' => $this->whenLoaded('turmas', fn () => $this->turmas->map(fn ($turma) => [
                'id' => $turma->id,
                'disciplina' => $turma->disciplina->nome,
                'periodo' => "{$turma->ano}/{$turma->semestre}",
            ])),
        ];
    }
}