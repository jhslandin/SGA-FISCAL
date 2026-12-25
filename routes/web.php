<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CasoEstudiantilDeceController;
use App\Http\Controllers\SeguimientoCasoDeceController;
use App\Http\Controllers\CuestionarioInclusionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bienestar/casos', [CasoEstudiantilDeceController::class, 'index'])->name('bienestar.casos.index');
Route::post('/bienestar/casos', [CasoEstudiantilDeceController::class, 'store'])->name('bienestar.casos.store');
Route::get('/bienestar/casos/{id}', [CasoEstudiantilDeceController::class, 'show'])->name('bienestar.casos.show');

Route::post('/bienestar/seguimientos/{casoId}', [SeguimientoCasoDeceController::class, 'store'])->name('bienestar.seguimientos.store');

Route::get('/bienestar/cuestionarios', [CuestionarioInclusionController::class, 'index'])->name('bienestar.cuestionarios.index');
Route::post('/bienestar/cuestionarios', [CuestionarioInclusionController::class, 'store'])->name('bienestar.cuestionarios.store');
