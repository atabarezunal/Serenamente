<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecordatorioMedicoController;
use App\Http\Controllers\SoporteTecnicoController;
use Google\Client;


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
    
    //Calendario
    Route::view('/calendar', 'calendar')->name('calendar.mostrar');

    // Soporte tecnico
    Route::resource('soporteTecnico', SoporteTecnicoController::class);
});

// Auth Breeze
require __DIR__.'/auth.php';

Route::get('/google-auth', function () {
    session(['user_id_for_token' => auth()->id()]);
    session(['redirect_after_google_auth' => url()->previous()]);

    $client = new Client();
    $client->setAuthConfig(storage_path('app/google_credentials.json'));
    $client->addScope(\Google\Service\Calendar::CALENDAR);
    $client->setRedirectUri(url('/google-auth-callback'));
    $client->setAccessType('offline');
    $client->setPrompt('consent');

    $authUrl = $client->createAuthUrl();

    return redirect($authUrl);
});

Route::get('/google-auth-callback', function () {
    $client = new Client();
    $client->setAuthConfig(storage_path('app/google_credentials.json'));
    $client->addScope(\Google\Service\Calendar::CALENDAR);
    $client->setRedirectUri(url('/google-auth-callback'));
    $client->setAccessType('offline');
    $client->setPrompt('consent');

    $code = request('code');

    if ($code && session()->has('user_id_for_token')) {
        $token = $client->fetchAccessTokenWithAuthCode($code);
        $userId = session('user_id_for_token');

        // Guarda token con nombre personalizado
        file_put_contents(storage_path("app/google/token_user_{$userId}.json"), json_encode($token));

        return redirect(session('redirect_after_google_auth', '/home'));
    }

    return redirect('/login')->with('error', 'No se recibió el código de autorización de Google.');
});

use App\Http\Controllers\RecordatorioController;

Route::get('/recordatorios-json', [RecordatorioMedicoController::class, 'json'])
    ->name('recordatorios.json');



