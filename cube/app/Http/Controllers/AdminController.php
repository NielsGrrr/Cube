<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Velo;
use App\Models\Accessoire;
use App\Models\Modele;
use App\Models\Millesime;
use App\Models\Cadre;
use App\Models\Couleur;
use App\Models\Taille;
use App\Models\Categorie;
use App\Models\Caracteristique;
use App\Models\Typecaracteristique;
use App\Models\Usage;
use App\Models\TypeVae;
use App\Models\Batterie;


class AdminController extends Controller
{
    public function dashboard()
    {
        $totalClients = Client::count();
        $totalVelos = Velo::count();
        return view("admin.dashboard-admin-home", compact('totalClients', 'totalVelos'));
    }

    public function velos()
    {
        $velos = Velo::with('article.photos')->get();
        return view("admin.dashboard-admin-velos", compact('velos'));
    }
    public function veloAdd()
    {
        $data = $this->getVeloFormData();
        return view("admin.dashboard-admin-velo-ajouter", $data);
    }

    public function veloEdit($id)
    {
        $velo = Velo::with('tailles')->findOrFail($id);
        $data = $this->getVeloFormData();
        return view("admin.dashboard-admin-velo-edit", array_merge(['velo' => $velo], $data));
    }

    /**
     * Récupère toutes les données nécessaires pour les formulaires d'ajout/édition de vélo.
     */
    private function getVeloFormData()
    {
        $modeles = Modele::all()->sortBy('nommodele');
        $millesimes = Millesime::all()->sortBy('annee');
        
        // Séparation Matériau / Forme
        $nomMateriaux = Cadre::select('nommateriau')->distinct()->orderBy('nommateriau')->pluck('nommateriau');
        $formeCadres = Cadre::select('formecadre')->distinct()->orderBy('formecadre')->pluck('formecadre');
        
        $couleurs = Couleur::all()->sortBy('nomcouleur');
        $tailles = Taille::all()->sortBy('idtaille');
        $categories = Categorie::all()->sortBy('nomcategorie');

        // 1. Pour créer une catégorie de Niveau 2, on doit choisir un parent de Niveau 1 (Racine).
        $parentsPourNiv2 = Categorie::enfants()->get();

        // 2. Pour créer une catégorie de Niveau 3, on doit choisir un parent de Niveau 2 (Enfant de racine).
        $parentsPourNiv3 = Categorie::petitsEnfants()->get();
        $typesCaracteristiques = Typecaracteristique::with('caracteristiques')->orderBy('nomtypecaracteristique')->get();
        
        $usages = Usage::all()->sortBy('nomusage');
        $typesVae = TypeVae::all()->sortBy('nomtypevae');
        $batteries = Batterie::all()->sortBy('capacite'); // Assuming capacite or similar column, or just all()

        return compact('modeles', 'millesimes', 'nomMateriaux', 'formeCadres', 'couleurs', 'tailles', 'categories', 'parentsPourNiv2', 'parentsPourNiv3', 'typesCaracteristiques', 'usages', 'typesVae', 'batteries');
    }

    public function accessoires()
    {
        $accessoires = Accessoire::all();
        return view("admin.dashboard-admin-accessoires", compact('accessoires'));
    }

    public function accessoireAdd() {
        $data = $this->getAccessoireFormData();
        return view("admin.dashboard-admin-accessoire-ajouter", $data);
    }

    public function accessoireEdit($id) {
        $accessoire = Accessoire::findOrFail($id);
        $data = $this->getAccessoireFormData();

        return view("admin.dashboard-admin-accessoire-edit", array_merge(['accessoire' => $accessoire], $data));
    }

    public function getAccessoireFormData() {
        $categories = Categorie::all()->sortBy('nomcategorie');

        $parentsPourNiv2 = Categorie::enfants()->get();
        $parentsPourNiv3 = Categorie::petitsEnfants()->get();

        return compact('categories', 'parentsPourNiv2', 'parentsPourNiv3');
    }

    public function quickCreateTypeCaracteristique(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255'
        ]);

        $type = Typecaracteristique::create([
            'nomtypecaracteristique' => $request->nom
        ]);

        return response()->json([
            'success' => true,
            'id' => $type->idtypecaracteristique,
            'nom' => $type->nomtypecaracteristique
        ]);
    }
    public function quickCreateCaracteristique(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'idtype' => 'required|exists:typecaracteristique,idtypecaracteristique'
        ]);

        $caracteristique = Caracteristique::create([
            'nomcaracteristique' => $request->nom,
            'idtypecaracteristique' => $request->idtype
        ]);

        return response()->json([
            'success' => true,
            'id' => $caracteristique->idcaracteristique,
            'nom' => $caracteristique->nomcaracteristique,
            'idtype' => $caracteristique->idtypecaracteristique
        ]);
    }
    
    public function runAnonymization(Request $request)
    {
        $request->validate([
            'date_limite' => 'required|date'
        ]);

        $dateChoisie = $request->input('date_limite');

        try {
            Artisan::call('rgpd:anonymize', [
                '--force' => true,
                '--date' => $dateChoisie
            ]);

            return back()->with('status', "Anonymisation effectuée pour les clients inactifs depuis le $dateChoisie.");
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }
}
