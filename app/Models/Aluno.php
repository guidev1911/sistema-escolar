<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Aluno extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricula',
        'nome',
        'email',
        'data_nascimento',
        'telefone',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'ativo' => 'boolean',
        ];
    }

    public function turmas(): BelongsToMany
    {
        return $this->belongsToMany(Turma::class, 'matriculas')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function notas(): HasMany
    {
        return $this->hasMany(Nota::class);
    }
}