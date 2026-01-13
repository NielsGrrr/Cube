<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    /**
     * 1. Affiche le formulaire de saisie du code (123456)
     */
    public function index()
    {
        // Sécurité : si on n'est pas en cours de processus 2FA, on retourne au login
        if (!session('auth_2fa_client_id')) {
            return redirect('/login');
        }
        return view('auth.twoFactor');
    }

    /**
     * 2. Vérifie le code SMS et connecte l'utilisateur
     */
    public function store(Request $request)
    {
        $request->validate(['two_factor_code' => 'required|integer']);

        // On récupère qui essaie de se connecter
        $userId = session('auth_2fa_client_id');
        if (!$userId) return redirect('/login');

        $client = Client::find($userId);

        // A. Vérification du code et de l'expiration
        if ($client->two_factor_code == $request->two_factor_code && 
            $client->two_factor_expires_at > now()) {

            // B. Le code est bon : On le nettoie en BDD
            $client->update([
                'two_factor_code' => null,
                'two_factor_expires_at' => null
            ]);

            // C. CONNEXION RÉELLE (C'est seulement maintenant qu'on le connecte)
            Auth::login($client);
            $request->session()->regenerate();
            
            // --- TA LOGIQUE SPÉCIFIQUE (Date + Redirection) ---
            
            // 1. Mise à jour de la date d'activité
            $client->update([
                'datederniereactivite' => now(),
            ]);

            // 2. Nettoyage de la session temporaire
            session()->forget('auth_2fa_client_id');

            // 3. Redirection selon le rôle
            if ($client->role == 'admin') {
                return redirect()->intended('/admin');
            }
            
            return redirect()->intended('/mon-compte');
        }

        // D. Si le code est mauvais
        return back()->withErrors(['two_factor_code' => 'Code invalide ou expiré']);
    }

    /**
     * 3. Affiche le formulaire "Ajouter un numéro" (Pour Google sans tel)
     */
    public function missingPhone()
    {
        if (!session('auth_2fa_client_id')) {
            return redirect('/login');
        }
        return view('auth.add_phone');
    }

    /**
     * 4. Enregistre le numéro manquant et envoie le code
     */
    public function storePhone(Request $request)
    {
        $request->validate([
            'mobile' => 'required|min:10', // Tu peux ajouter regex si tu veux
        ]);

        $clientId = session('auth_2fa_client_id');
        $client = Client::find($clientId);

        // Petit nettoyage : Si l'user met "06...", on transforme en "+336..." pour Twilio
        $phone = $request->mobile;
        if (substr($phone, 0, 0) === '0') {
            $phone = '+33' . substr($phone, 1);
        }

        // On sauvegarde le numéro
        $client->update(['mobile' => $phone]);

        // On lance le processus 2FA maintenant qu'on a le numéro
        $client->generateTwoFactorCode();
        $client->sendTwoFactorCode();

        // On l'envoie vers la page de code
        return redirect()->route('2fa.index');
    }
    
    /**
     * 5. Renvoyer le code (Lien "Renvoyer code")
     */
    public function resend()
    {
        $userId = session('auth_2fa_client_id');
        
        if ($userId) {
            $client = Client::find($userId);
            
            // Si toujours pas de numéro (cas rare), on renvoie vers l'ajout de tel
            if (empty($client->mobile)) {
                 return redirect()->route('2fa.phone.missing');
            }

            $client->generateTwoFactorCode();
            $client->sendTwoFactorCode();
            
            return back()->with('status', 'Le code a été renvoyé sur votre mobile.');
        }
        
        return redirect('/login');
    }
}