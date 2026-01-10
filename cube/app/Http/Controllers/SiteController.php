<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class SiteController extends Controller
{
    public function index()
    {
        return view('home');
    }
    public function contact()
    {
        return view('contact');
    }
    public function message(Request $request)
    {
        // 1. Validation des champs (Sécurité)
        $validatedData = $request->validate([
            'objet' => 'required|string',
            'email' => 'required|email',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string',
            'message' => 'required|string',
            'rgpd' => 'accepted', // Vérifie que la case est cochée
        ]);

        // 2. Envoi du mail
        // Remplacez 'admin@cube.fr' par l'adresse qui doit recevoir les notifs
        // Comme on est sur Mailtrap, ça ira dans votre Sandbox peu importe l'adresse ici
        Mail::to('admin@cubebikes.fr')->send(new ContactMail($validatedData));

        // 3. Retour avec message de succès
        return redirect()->back()->with('status', 'Votre message a bien été envoyé !');
    }

    public function cgu()
    {
        return view('cgu');
    }
}
