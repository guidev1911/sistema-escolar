<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Disciplina extends Model
{
    use HasFactory;

    protected $fillable = ['codigo', 'nome', 'carga_horaria'];

    public function turmas(): HasMany
    {
        return $this->hasMany(Turma::class);
    }
}