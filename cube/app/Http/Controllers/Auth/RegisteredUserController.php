<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Civilite;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Carbon\Carbon;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register', ['civilites' => Civilite::all()]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. VALIDATION
        // Laravel renvoie automatiquement vers le formulaire avec les erreurs si ça échoue.
        $request->validate([
            'prenom' => [
                'required',
                'string',
                'max:50',
                // Regex autorisant : Lettres (min/maj), accents, espaces, tirets et apostrophes
                'regex:/^[a-zA-ZàâäéèêëîïôöùûüÿçÀÂÄÉÈÊËÎÏÔÖÙÛÜŸÇ\s\-\']+$/'
            ],
            'nom' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-zA-ZàâäéèêëîïôöùûüÿçÀÂÄÉÈÊËÎÏÔÖÙÛÜŸÇ\s\-\']+$/'
            ],
            // Vérifie que l'email n'existe pas déjà dans la table 'clients'
            'email' => 'required|email|unique:client,email',
            // Mot de passe obligatoire à la création
            'motdepasse' => 'required|string|min:8',
            'civilite' => 'required|integer',
            'datenaissance' => 'nullable|before:today-18 years',
        ], [
            // Messages personnalisés
            'prenom.regex' => 'Le prénom doit contenir des lettres et des caractères spéciaux autorisés.',
            'nom.regex' => 'Le nom doit contenir des lettres et des caractères spéciaux autorisés.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'nom.required' => 'Le nom est obligatoire.',
            'email.unique' => 'Un compte existe déjà avec cet email.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'motdepasse.required' => 'Le mot de passe est obligatoire.',
            'motdepasse.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'datenaissance.before' => 'Vous devez avoir au moins 18 ans.',
            'civilite.required' => 'La civilité est obligatoire.',

        ]);

        $c = new Client;
        $c->prenomclient = ucfirst(strtolower($request->input("prenom")));
        $c->nomclient = ucfirst(strtolower($request->input("nom")));
        $c->email = $request->input("email");
        $c->motdepasse = Hash::make($request->input("motdepasse"));
        $c->idcivilite = $request->input("civilite");
        if ($request->input("datenaissance") != "") {
            $c->datenaissance = $request->input("datenaissance");
        }
        $c->newsletter = $request->has("newsletter");
        $c->datederniereactivite = Carbon::now();
        $c->save();

        event(new Registered($c));

        Auth::login($c);

        return redirect('client/' . $c->idclient);
    }
}
