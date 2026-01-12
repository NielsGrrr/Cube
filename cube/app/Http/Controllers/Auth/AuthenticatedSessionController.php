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
        $request->authenticate();

        $request->session()->regenerate();

        $id = Auth::id();
        $client = Client::findOrFail($id);
        $client->update([
            'datederniereactivite' => now(),
        ]);

        if ($client->role == 'admin') {
            return redirect()->intended('/admin');
        }
        return redirect()->intended('/mon-compte');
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
