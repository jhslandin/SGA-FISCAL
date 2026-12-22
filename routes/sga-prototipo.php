<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\SgaCrudLocalOnly;
use App\Http\Controllers\Sga\HorarioClaseController;
use App\Http\Controllers\Sga\EventoInstitucionalController;
use App\Http\Controllers\Sga\ActividadEventoController;

Route::prefix('sga-prototipo')->name('sga-prototipo.')->group(function () {
    Route::view('/', 'sga.inicio')->name('inicio');
    Route::view('/usuarios', 'sga.usuarios')->name('usuarios');

    // CRUD local de prueba; integrar auth y roles oficiales antes de usar MySQL grupal.
    Route::middleware(SgaCrudLocalOnly::class)->group(function () {
        Route::get('/horarios', [HorarioClaseController::class, 'index'])->name('horarios');
        Route::get('/horarios/crear', [HorarioClaseController::class, 'create'])->name('horarios.create');
        Route::post('/horarios', [HorarioClaseController::class, 'store'])->name('horarios.store');
        Route::get('/horarios/{horario}/editar', [HorarioClaseController::class, 'edit'])->whereNumber('horario')->name('horarios.edit');
        Route::put('/horarios/{horario}', [HorarioClaseController::class, 'update'])->whereNumber('horario')->name('horarios.update');
        Route::delete('/horarios/{horario}', [HorarioClaseController::class, 'destroy'])->whereNumber('horario')->name('horarios.destroy');

        Route::get('/eventos', [EventoInstitucionalController::class, 'index'])->name('eventos');
        Route::get('/eventos/crear', [EventoInstitucionalController::class, 'create'])->name('eventos.create');
        Route::post('/eventos', [EventoInstitucionalController::class, 'store'])->name('eventos.store');
        Route::get('/eventos/{evento}/editar', [EventoInstitucionalController::class, 'edit'])->whereNumber('evento')->name('eventos.edit');
        Route::put('/eventos/{evento}', [EventoInstitucionalController::class, 'update'])->whereNumber('evento')->name('eventos.update');
        Route::delete('/eventos/{evento}', [EventoInstitucionalController::class, 'destroy'])->whereNumber('evento')->name('eventos.destroy');

        Route::get('/actividades', [ActividadEventoController::class, 'index'])->name('actividades');
        Route::get('/actividades/crear', [ActividadEventoController::class, 'create'])->name('actividades.create');
        Route::post('/actividades', [ActividadEventoController::class, 'store'])->name('actividades.store');
        Route::get('/actividades/{actividad}/editar', [ActividadEventoController::class, 'edit'])->whereNumber('actividad')->name('actividades.edit');
        Route::put('/actividades/{actividad}', [ActividadEventoController::class, 'update'])->whereNumber('actividad')->name('actividades.update');
        Route::delete('/actividades/{actividad}', [ActividadEventoController::class, 'destroy'])->whereNumber('actividad')->name('actividades.destroy');

    });
});
