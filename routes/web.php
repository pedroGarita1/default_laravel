<?php

use App\Http\Controllers\Vistas;
use App\Http\Controllers\RegistroUsuarioController;
use Illuminate\Support\Facades\Route;

Route::controller(Vistas::class)->group(function () {
    Route::get('/', 'index')->name('view-inicio');
    Route::get('/editar-usuario/{id}', 'editarUsuario')->name('view-editar-usuario');
});
Route::controller(RegistroUsuarioController::class)->group(function () {
    Route::post('/registro-usuario', 'store')->name('registroU-store');
    Route::put('/registro-usuario/{id}', 'update')->name('registroU-update');
    Route::delete('/registro-usuario/{id}', 'destroy')->name('registroU-destroy');
});
