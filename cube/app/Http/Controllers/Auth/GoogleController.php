<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    // 1. Redirige l'utilisateur vers Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // 2. Google renvoie l'utilisateur ici avec ses infos
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // On cherche si un client existe déjà avec cet email ou ce google_id
            $existingClient = Client::where('email', $googleUser->email)
                                    ->orWhere('google_id', $googleUser->id)
                                    ->first();

            if ($existingClient) {
                // --- CONNEXION ---
                // Si le client n'avait pas encore son Google ID (ex: inscrit par email avant), on l'ajoute
                if (empty($existingClient->google_id)) {
                    $existingClient->update(['google_id' => $googleUser->id]);
                }

                Auth::login($existingClient);
                return redirect()->intended('/mon-compte'); // Ou /admin selon le rôle

            } else {
                // --- INSCRIPTION (CRÉATION) ---
                
                // Google donne un nom complet (ex: "Jean Dupont"). On essaie de séparer.
                $nameParts = explode(' ', $googleUser->name, 2);
                $prenom = $nameParts[0]; 
                $nom = $nameParts[1] ?? ''; // Si pas de nom de famille, on laisse vide

                $newClient = Client::create([
                    'prenomclient' => $prenom,
                    'nomclient' => $nom,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'motdepasse' => Hash::make(Str::random(16)), // Mot de passe aléatoire sécurisé
                    // Ajoute ici tes autres champs par défaut si nécessaire (date creation, role...)
                    'role' => 'client', 
                ]);

                Auth::login($newClient);
                return redirect('/mon-compte');
            }

        } catch (\Exception $e) {
            // En cas d'erreur (annulation par l'utilisateur...), on retourne au login
            return redirect('/login')->withErrors(['email' => 'Erreur de connexion Google.']);
        }
    }
}