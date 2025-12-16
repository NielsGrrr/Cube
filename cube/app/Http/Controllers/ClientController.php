<?php

namespace App\Http\Controllers;
use App\Models\Commande;

use App\Models\Client;
use App\Models\Civilite;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClientController extends Controller
{
    // Liste des clients
    public function index()
    {
        $id = Auth::id();
        return view("client-list", ['clients' => Client::all()]);
    }
    // Afficher le tableau de bord d'un client
    public function dashboard()
    {
        $id = Auth::id();
        $client = Client::with('adresses')->findOrFail($id);
        return view('client-dashboard', ['client' => $client]);
    }
    // Afficher le profil d'un client (formulaire pré-rempli)
    public function profile()
    {
        $id = Auth::id();
        $client = Client::findOrFail($id);
        return view('client-dashboard-profile', ['client' => $client], ['civilites' => Civilite::all()]);
    }
    public function donnees()
    {
        $id = Auth::id();
        $client = Client::findOrFail($id);
        return view('client-dashboard-donnees', ['client' => $client]);
    }
    // Mettre à jour le profil d'un client
    public function update(Request $request)
    {
        $id = Auth::id();
        $client = Client::findOrFail($id);

        // VALIDATION
        $request->validate([
            'email' => 'required|email|unique:client,email,' . $id . ',idclient', // Ignore l'email actuel du client
            'prenom' => 'required|string|max:50',
            'nom' => 'required|string|max:50',
            'civilite' => 'required|integer',
            'datenaissance' => 'nullable|date',
        ]);

        // PREPARATION DES DONNEES
        $data = [
            'prenomclient' => $request->prenom,
            'nomclient' => $request->nom,
            'email' => $request->email,
            'idcivilite' => $request->civilite,
            'datenaissance' => $request->datenaissance,
            'newsletter' => $request->has('newsletter'),
        ];

        // MISE A JOUR DU MOT DE PASSE (Seulement si rempli)
        if ($request->filled('password')) {
            $data['motdepasse'] = Hash::make($request->password);
        }

        // UPDATE
        $client->update($data);

        return back()->with('success', 'Votre profil a été mis à jour avec succès.');
    }
    // Recupérer les adresses d'un client
    public function addresslist()
    {
        $id = Auth::id();
        $client = Client::with('adresses')->findOrFail($id);
        return view('client-dashboard-address-list', ['client' => $client]);
    }
    // Ajouter une adresse à un client
    public function addressAdd()
    {
        $id = Auth::id();
        $client = Client::with('adresses')->findOrFail($id);
        return view("client-dashboard-address-add", ['client' => $client]);
    }
    // Reinitialiser le mot de passe d'un client
    public function reinitialiserMdp()
    {
        $id = Auth::id();
        $client = Client::with('adresses')->findOrFail($id);
        return view("auth.reset-password", ['client' => $client]);
    }
    // Récuperer les commandes d'un client
    public function commandeList()
    {
        /*$id_test = 9;
        $id = Auth::id();


        $commandes = Commande::query()
            ->leftjoin('est', 'est.idcommande', '=', 'commande.idcommande')
            ->leftjoin('date', 'date.iddate', '=', 'est.iddate')
            ->where('commande.idclient', $id)
            ->select([
                'commande.idcommande',
                'date.datedate as date_commande',
                'est.nometat',
                'est.codeetat'
            ])


            ->orderBy('commande.idcommande', 'desc')
            ->get();*/

            $id = Auth::id();
        $client = Client::with('commandes')->findOrFail($id);
        return view('client-dashboard-commands', [
            'client' => $client
        ]);
    }

    // Exporter les données personnelles d'un client
    public function export()
    {
        $id = Auth::id();
        $client = Client::with('adresses', 'commandes')->findOrFail($id);

        $fileName = 'donnees_personnelles_' . date('d-m-Y') . '.csv';
        $headers = [
            "Content-type" => "text/csv; charset=utf-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($client) {
            $file = fopen('php://output', 'w');

            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, ['=== INFORMATIONS PERSONNELLES ==='], ';');

            fputcsv($file, ['ID Client', 'Civilité', 'Prénom', 'Nom', 'Email', 'Date de naissance', 'Date dernière activité'], ';');
            fputcsv($file, [
                $client->idclient,
                $client->civilite->nomcivilite,
                $client->prenomclient,
                $client->nomclient,
                $client->email,
                $client->datenaissance,
                $client->datederniereactivite
            ], ';');

            fputcsv($file, [], ';');
            fputcsv($file, [], ';');

            fputcsv($file, ['=== MES ADRESSES ==='], ';');
            fputcsv($file, ['Rue', 'Code Postal', 'Ville', 'Pays'], ';');

            if ($client->adresses->isNotEmpty()) {

                foreach ($client->adresses as $adresse) {
                    fputcsv($file, [
                        $adresse->rue,
                        $adresse->codepostal,
                        $adresse->ville,
                        $adresse->pays
                    ], ';');
                }
            } else {
                fputcsv($file, ['Aucune adresse enregistrée'], ';');
            }

            fputcsv($file, [], ';');
            fputcsv($file, [], ';');

            fputcsv($file, ['=== MES COMMANDES ==='], ';');
            fputcsv($file, ['ID Commande', 'Date de commande', 'Adresse de livraison', 'Adresse de facturation', 'Magasin', 'Mode de livraison', 'Mode de paiement'], ';');
            if ($client->commandes->isNotEmpty()) {
                foreach ($client->commandes as $commande) {

                    /*fputcsv($file, [
                        $commande->idcommande,
                        $commande->datecommande,
                        $commande->adresselivraison->rue,
                        $commande->adresselivraison->codepostal,
                        $commande->adresselivraison->ville,
                        $commande->adresselivraison->pays,
                        $commande->magasin->nommagasin,
                        $commande->modepaiement->nommodepaiement,
                        $commande->modelivraison->nommodelivraison
                    ], ';');*/
                }
            } else {
                fputcsv($file, ['Aucune commande enregistrée'], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    // Supprimer un client
    public function delete()
    {
        $id = Auth::id();
        $client = Client::findOrFail($id);

        foreach ($client->adresses as $adresse) {
            $client->adresses()->detach($adresse->idadresse);
            $adresse->delete();
        }

        $client->delete();
        Auth::logout();
        return redirect('/')->with('status', 'Votre compte et toutes vos données ont été supprimés avec succès.');
    }
}
