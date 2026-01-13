<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Client;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        $previousUrl = url()->previous();
        $currentUrl = url()->current();

        if ($previousUrl != $currentUrl && $previousUrl != route('login') && !str_contains($previousUrl, 'botman')) {
            session(['url.intended' => $previousUrl]);
        }

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */

public function store(LoginRequest $request): RedirectResponse
{
    $credentials = $request->only('email', 'password');

    // On vérifie le mot de passe SANS connecter l'utilisateur
    if (Auth::validate($credentials)) {
        
        $client = Client::where('email', $request->email)->first();

        // 1. Mise en session 2FA
        session(['auth_2fa_client_id' => $client->idclient]);

        // 2. Vérif si 2FA activé
        if ($client->is_2fa_enabled && !empty($client->mobile)) {
             // 3. Envoi du code
            $client->generateTwoFactorCode();
            $client->sendTwoFactorCode();

            // 4. On va vers la page du code
            return redirect()->route('2fa.index');
        }
        
        // Si pas de 2FA, on connecte direct
        Auth::login($client);
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    return back()->withErrors(['email' => 'Identifiants incorrects.']);
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
