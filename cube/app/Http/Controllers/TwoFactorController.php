<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    // Affiche le formulaire
    public function index()
    {
        return view('auth.twoFactor');
    }

    // Vérifie le code
    public function store(Request $request)
    {
        $request->validate([
            'two_factor_code' => 'required|integer',
        ]);

        // On récupère l'ID de l'utilisateur en attente dans la session
        $userId = session('auth_2fa_client_id');

        if (!$userId) {
            return redirect('/login');
        }

        $client = Client::find($userId);

        // Vérification du code
        if ($client->two_factor_code == $request->two_factor_code && 
            $client->two_factor_expires_at > now()) {

            // Code Bon ! On reset les champs 2FA
            $client->update([
                'two_factor_code' => null,
                'two_factor_expires_at' => null
            ]);

            // ON CONNECTE RÉELLEMENT L'UTILISATEUR
            Auth::login($client);
            
            // On nettoie la session temporaire
            session()->forget('auth_2fa_client_id');

            return redirect()->intended('/mon-compte');
        }

        return back()->withErrors(['two_factor_code' => 'Le code est invalide ou expiré.']);
    }
    
    // Renvoyer le code
    public function resend()
    {
        $userId = session('auth_2fa_client_id');
        if ($userId) {
            $client = Client::find($userId);
            $client->generateTwoFactorCode();
            $client->sendTwoFactorCode();
            return back()->with('status', 'Le code a été renvoyé.');
        }
        return redirect('/login');
    }
}