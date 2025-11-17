<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecordatorioMedicoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas principales de la aplicación.
|
*/


Route::get('/', function () {
    return redirect()->route('dashboard');
})->middleware('auth');


// Rutas protegidas por login
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Recordatorios médicos
    Route::resource('recordatorios', RecordatorioMedicoController::class);

    //Accesibilidad
    Route::view('/font-size', 'font-size')->name('font-size.mostrar');
});

// Auth Breeze
require __DIR__.'/auth.php';
