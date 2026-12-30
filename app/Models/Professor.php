<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Professor extends Model
{
    use HasFactory;

    protected $table = 'professores';

    protected $fillable = ['nome', 'email', 'especialidade', 'user_id'];

    public function turmas(): HasMany
    {
        return $this->hasMany(Turma::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}