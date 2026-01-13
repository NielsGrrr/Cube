<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Client;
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
            $client = Client::where('email', $googleUser->email)
                            ->orWhere('google_id', $googleUser->id)
                            ->first();

            if ($client) {
                // --- CAS : UTILISATEUR EXISTANT ---
                // Si le client n'avait pas encore son Google ID (ex: inscrit par email avant), on l'ajoute
                if (empty($client->google_id)) {
                    $client->update(['google_id' => $googleUser->id]);
                }
            } else {
                // --- CAS : NOUVEL UTILISATEUR (INSCRIPTION) ---
                
                // Séparation Nom/Prénom
                $nameParts = explode(' ', $googleUser->name, 2);
                $prenom = $nameParts[0]; 
                $nom = $nameParts[1] ?? ''; 

                $client = Client::create([
                    'prenomclient' => $prenom,
                    'nomclient' => $nom,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'motdepasse' => Hash::make(Str::random(16)), // Mot de passe aléatoire
                    'role' => 'client', 
                ]);
            }

            // --- DÉBUT DE LA LOGIQUE 2FA ---
            // On ne connecte PAS l'utilisateur tout de suite (pas de Auth::login)

            // 1. On stocke l'ID du client dans une session temporaire pour le contrôleur 2FA
            // Note : J'utilise ->idclient car c'est ta clé primaire
            session(['auth_2fa_client_id' => $client->idclient]);

            // 2. On génère le code et on l'envoie (SMS ou Log)
            $client->generateTwoFactorCode();
            $client->sendTwoFactorCode();

            // 3. On redirige vers la page où il doit entrer le code reçu
            return redirect()->route('2fa.index');

        } catch (\Exception $e) {
            // En cas d'erreur (annulation par l'utilisateur...), on retourne au login
            // Tu peux décommenter la ligne suivante pour voir l'erreur exacte si besoin :
            // dd($e->getMessage());
            return redirect('/login')->withErrors(['email' => 'Erreur de connexion Google.']);
        }
    }
}