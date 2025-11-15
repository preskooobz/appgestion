<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $key = $request->ip();

        // Limiter à 5 tentatives par minute
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            Log::warning('Tentatives de connexion excessives', [
                'ip' => $request->ip(),
                'email' => $request->email
            ]);

            throw ValidationException::withMessages([
                'email' => "Trop de tentatives. Réessayez dans {$seconds} secondes."
            ]);
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8'],
        ]);

        // Ne pas utiliser "remember me" - toujours false
        if (Auth::attempt($credentials, false)) {
            RateLimiter::clear($key);
            $request->session()->regenerate();

            // Définir une durée de session courte (120 minutes)
            config(['session.lifetime' => 120]);

            Log::info('Connexion réussie', ['user_id' => Auth::id(), 'ip' => $request->ip()]);

            return redirect()->intended(route('cv.index'));
        }

        RateLimiter::hit($key, 60);

        Log::warning('Tentative de connexion échouée', [
            'email' => $request->email,
            'ip' => $request->ip()
        ]);

        throw ValidationException::withMessages([
            'email' => 'Les identifiants ne correspondent pas.',
        ]);
    }

    public function destroy(Request $request)
    {
        Log::info('Déconnexion', ['user_id' => Auth::id()]);

        // Récupérer l'ID utilisateur avant de détruire la session
        $userId = Auth::id();

        // Déconnexion complète
        Auth::guard('web')->logout();

        // Invalider la session
        $request->session()->invalidate();

        // Régénérer le token CSRF
        $request->session()->regenerateToken();

        // Supprimer tous les cookies de session
        foreach ($request->cookies as $cookie) {
            cookie()->queue(cookie()->forget($cookie));
        }

        // Supprimer le cookie "remember_me" s'il existe
        if ($request->hasCookie(Auth::getRecallerName())) {
            cookie()->queue(cookie()->forget(Auth::getRecallerName()));
        }

        return redirect('/')->with('status', 'Déconnexion réussie');
    }
}
