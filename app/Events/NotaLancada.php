<?php

namespace App\Events;

use App\Models\Nota;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotaLancada
{
    use Dispatchable, SerializesModels;

    public function __construct(public Nota $nota) {}
}