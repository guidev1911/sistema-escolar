<?php

use App\Http\Controllers\AlunoController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\TurmaController;
use App\Http\Controllers\NotaController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::redirect('/', '/alunos');
    Route::resource('alunos', AlunoController::class);
});

Route::resource('turmas', TurmaController::class)->only(['index', 'show']);
Route::post('turmas/{turma}/matriculas', [MatriculaController::class, 'store'])
    ->name('turmas.matriculas.store');
Route::delete('turmas/{turma}/matriculas/{aluno}', [MatriculaController::class, 'destroy'])
    ->name('turmas.matriculas.destroy');
Route::get('turmas/{turma}/notas', [NotaController::class, 'index'])->name('turmas.notas.index');
Route::post('turmas/{turma}/notas', [NotaController::class, 'store'])->name('turmas.notas.store');
Route::delete('notas/{nota}', [NotaController::class, 'destroy'])->name('notas.destroy');