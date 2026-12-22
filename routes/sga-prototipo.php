<?php

use Illuminate\Support\Facades\Route;

// Rutas de demostración: no modifican las tablas ni consultan datos reales.
Route::prefix('sga-prototipo')->name('sga-prototipo.')->group(function () {
    Route::view('/', 'sga.inicio')->name('inicio');
    Route::view('/usuarios', 'sga.usuarios')->name('usuarios');
    Route::view('/horarios', 'sga.horarios')->name('horarios');
    Route::view('/eventos', 'sga.eventos')->name('eventos');
    Route::view('/actividades', 'sga.actividades')->name('actividades');
});
