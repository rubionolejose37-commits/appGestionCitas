<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use Illuminate\Support\Str;

class SocialController extends Controller
{
    /**
     * Redirige al usuario al proveedor de autenticación.
     */
    public function redirectToProvider($provider)
    {
        // Validamos que el proveedor sea soportado
        if (!in_array($provider, ['google', 'github'])) {
            abort(404);
        }
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Maneja el callback de vuelta del proveedor.
     */
    public function handleProviderCallback($provider)
    {
        try {
            // Obtenemos el usuario desde el proveedor
            $socialUser = Socialite::driver($provider)->stateless()->user();
            
            // Buscamos si el usuario ya existe por email
            $user = User::where('email', $socialUser->getEmail())->first();

            // Si el usuario no existe, lo registramos
            if (!$user) {
                $user = User::create([
                    'name'     => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Usuario Social',
                    'email'    => $socialUser->getEmail(),
                    'password' => Hash::make(Str::random(24)), // Contraseña aleatoria segura
                ]);
            }

            // Iniciamos sesión
            Auth::login($user, true); // El 'true' mantiene la sesión recordada
            
            // Redirigimos al inicio o a su panel
            return redirect('/');

        } catch (Exception $e) {
            // Si hay un error, lo registramos en los logs de Laravel 
            // (puedes verlos en storage/logs/laravel.log)
            \Log::error('Error de autenticación social: ' . $e->getMessage());

            // Redirigimos con un mensaje amigable en lugar de romper la web
            return redirect('/login')->withErrors([
                'email' => 'No pudimos iniciar sesión con ' . ucfirst($provider) . '. Por favor, intenta de nuevo.'
            ]);
        }
    }
}