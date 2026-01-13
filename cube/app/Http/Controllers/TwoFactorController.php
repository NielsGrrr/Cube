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
   // TwoFactorController.php

public function store(Request $request)
{
    $request->validate(['two_factor_code' => 'required|integer']);

    $userId = session('auth_2fa_client_id');
    if (!$userId) return redirect('/login');

    $client = Client::find($userId);

    // Vérification du code
    if ($client->two_factor_code == $request->two_factor_code && 
        $client->two_factor_expires_at > now()) {

        // A. Nettoyage du code
        $client->update([
            'two_factor_code' => null,
            'two_factor_expires_at' => null
        ]);

        // B. CONNEXION RÉELLE
        Auth::login($client);
        $request->session()->regenerate(); // Sécurité session
        
        // --- C'EST ICI QU'ON RECOLLE TON CODE PRÉCIEUX ---
        
        // 1. Mise à jour de la date d'activité
        $client->update([
            'datederniereactivite' => now(),
        ]);

        // 2. Nettoyage de la session temporaire 2FA
        session()->forget('auth_2fa_client_id');

        // 3. TA REDIRECTION SPÉCIFIQUE
        if ($client->role == 'admin') {
            return redirect()->intended('/admin');
        }
        
        return redirect()->intended('/mon-compte');
    }

    return back()->withErrors(['two_factor_code' => 'Code invalide ou expiré']);
}
    
    // Renvoyer le code
    public function resend()
    {
        $userId = session('auth_2fa_client_id');
        if ($userId) {
            $client = Client::find($userId);
            
            if (empty($client->mobile)) {
                return back()->withErrors(['two_factor_code' => "Aucun numéro de mobile associé à ce compte."]);
            }

            $client->generateTwoFactorCode();
            $client->sendTwoFactorCode();
            return back()->with('status', 'Le code a été renvoyé.');
        }
        return redirect('/login');
    }
}