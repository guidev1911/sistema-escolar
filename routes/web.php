<?php

use App\Http\Controllers\AlunoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/alunos');
Route::resource('alunos', AlunoController::class);