<?php

namespace App\Http\Controllers;

use App\Models\Adresse;
use App\Models\Client;
use Illuminate\Http\Request;

class AdresseController extends Controller
{
    public function save(Request $request, $idClient){
        // 1. VALIDATION
    // Si ça échoue, redirect auto vers le formulaire avec les erreurs
    $validated = $request->validate([
        'rue'        => 'required|string|max:255',
        'codepostal' => 'required|string|regex:/^[0-9]{5}$/|max:5', // String car certains pays ont des lettres (ex: UK, Canada)
        'ville'      => 'required|string|max:100',
        'pays'       => 'required|string|max:100',
    ], [
        // Messages personnalisés (optionnel)
        'rue.required'        => 'L\'adresse est obligatoire.',
        'codepostal.required' => 'Le code postal est obligatoire.',
        'ville.required'      => 'La ville est obligatoire.',
        'pays.required'       => 'Le pays est obligatoire.',
        'codepostal.regex'    => 'Le code postal doit contenir exactement 5 chiffres.',
    ]);

        if ($validated) {
            $adresse = new Adresse;
            $adresse->rue = $request->input('rue');
            $adresse->codepostal = $request->input('codepostal');
            $adresse->ville = $request->input('ville');
            $adresse->pays = $request->input('pays');
            $adresse->save();

            $client = Client::findOrFail($idClient);
            
            $client->adresses()->attach($adresse->idadresse);

            return redirect('client/'.$idClient.'/address');
        }
    }
    public function delete($idClient, $idAdresse){
        $client = Client::findOrFail($idClient);
        $client->adresses()->detach($idAdresse);
        if ($client->adresses()->count() == 0) {
            redirect('client/'.$idClient);
        }
        return redirect('client/'.$idClient.'/address');
    }
}
