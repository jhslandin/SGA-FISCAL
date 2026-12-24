<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogoBibliograficoController;
use App\Http\Controllers\RecursoBibliograficoController;
use App\Http\Controllers\RecursoDigitalController;
// Solo desarrollo local. En integración, sustituir por middleware de autenticación y permisos del equipo.
Route::prefix('biblioteca')->name('biblioteca.')->middleware(\App\Http\Middleware\BibliotecaLocal::class)->group(function(){
 Route::view('/', 'biblioteca.index')->name('index');
 Route::resource('catalogo', CatalogoBibliograficoController::class)->parameters(['catalogo'=>'id']);
 Route::resource('bibliograficos', RecursoBibliograficoController::class)->parameters(['bibliograficos'=>'id']);
 Route::resource('digitales', RecursoDigitalController::class)->parameters(['digitales'=>'id']);
});
