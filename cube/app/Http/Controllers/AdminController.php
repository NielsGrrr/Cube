<?php

namespace App\Http\Controllers;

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
        $modeles = Modele::all()->sortBy('nommodele');
        $millesimes = Millesime::all()->sortBy('annee');
        $materiaux = Cadre::all()->sortBy('nomcadre');
        $couleurs = Couleur::all()->sortBy('nomcouleur');
        $tailles = Taille::all()->sortBy('nomtaille');
        $categories = Categorie::all()->sortBy('nomcategorie');
        // 1. Pour créer une catégorie de Niveau 2, on doit choisir un parent de Niveau 1.
        // Les parents de Niv 1 sont ceux qui n'ont PAS de parent (NULL).
        $parentsPourNiv2 = Categorie::whereNull('cat_idcategorie')
            ->orderBy('nomcategorie')
            ->get();

        // 2. Pour créer une catégorie de Niveau 3, on doit choisir un parent de Niveau 2.
        // Les parents de Niv 2 sont ceux dont le parent EST dans la liste des racines.
        // (C'est-à-dire : Les enfants des racines).
        $idsRacines = $parentsPourNiv2->pluck('idcategorie');

        $parentsPourNiv3 = Categorie::whereIn('cat_idcategorie', $idsRacines)
            ->distinct('nomcategorie')
            ->orderBy('nomcategorie')
            ->get();
        return view("admin.dashboard-admin-velo-ajouter", compact('modeles', 'millesimes', 'materiaux', 'couleurs', 'tailles', 'categories', 'parentsPourNiv2', 'parentsPourNiv3'));
    }
    public function accessoires()
    {
        $accessoires = Accessoire::all();
        return view("admin.dashboard-admin-accessoires", compact('accessoires'));
    }
    public function veloEdit($id)
    {
        $velo = Velo::find($id);
        $modeles = Modele::all()->sortBy('nommodele');
        $millesimes = Millesime::all()->sortBy('annee');
        $materiaux = Cadre::all()->sortBy('nomcadre');
        $couleurs = Couleur::all()->sortBy('nomcouleur');
        $tailles = Taille::all()->sortBy('nomtaille');
        $categories = Categorie::all()->sortBy('nomcategorie');
        // 1. Pour créer une catégorie de Niveau 2, on doit choisir un parent de Niveau 1.
        // Les parents de Niv 1 sont ceux qui n'ont PAS de parent (NULL).
        $parentsPourNiv2 = Categorie::whereNull('cat_idcategorie')
            ->orderBy('nomcategorie')
            ->get();

        // 2. Pour créer une catégorie de Niveau 3, on doit choisir un parent de Niveau 2.
        // Les parents de Niv 2 sont ceux dont le parent EST dans la liste des racines.
        // (C'est-à-dire : Les enfants des racines).
        $idsRacines = $parentsPourNiv2->pluck('idcategorie');

        $parentsPourNiv3 = Categorie::whereIn('cat_idcategorie', $idsRacines)
            ->distinct('nomcategorie')
            ->orderBy('nomcategorie')
            ->get();
        return view("admin.dashboard-admin-velo-edit", compact('velo', 'modeles', 'millesimes', 'materiaux', 'couleurs', 'tailles', 'categories', 'parentsPourNiv2', 'parentsPourNiv3'));
    }
}
