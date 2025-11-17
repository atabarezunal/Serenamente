<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Google\Client;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }


    protected function authenticated(Request $request, $user)
    {
        $tokenPath = storage_path("app/google/token_user_{$user->id}.json");

        if (!file_exists($tokenPath)) {
            // Crear cliente Google
            $client = new Client();
            $client->setAuthConfig(storage_path('app/google/credentials.json'));
            $client->addScope(\Google\Service\Calendar::CALENDAR);
            $client->setRedirectUri(url('/google-auth-callback'));
            $client->setAccessType('offline');
            $client->setPrompt('consent');

            // Guardar datos en sesión
            session([
                'redirect_after_google_auth' => $user->role->name_role === 'Administrador'
                    ? route('welcome.mostrar')
                    : route('students.mostrar'),
                'user_id_for_token' => $user->id
            ]);

            return redirect()->away($client->createAuthUrl());
        }

        return $user->role->name_role === 'Administrador'
            ? redirect()->route('welcome.mostrar')
            : redirect()->route('students.mostrar');
    }
}