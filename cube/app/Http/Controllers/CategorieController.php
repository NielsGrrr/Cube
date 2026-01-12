<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Couleur;
use App\Models\Millesime;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CategorieController extends Controller
{
    public function index(){
    	return view ("categorie-list", ['categories'=>Categorie::all() ]);
    }
  
    public function nom(){
        $categorie = Categorie::select('cat_idcategorie', 'nomcategorie', DB::raw('COUNT(*) as count'))
            ->where('cat_idcategorie',1)
            ->groupBy('cat_idcategorie','nomcategorie')
            ->get();
            
        return view("categorie-nom", ['categorie' => $categorie]);
    }

    public function effetsPeinture(){
        $effets = Couleur::select('effetpeinture', DB::raw('COUNT(idcouleur) as nombre_couleurs'))
            ->groupBy('effetpeinture')
            ->get();
            
        return view("categorie-couleur", ['effets' => $effets]);
    }

    public function show($name)
    {
        $categorie = Categorie::where('nomcategorie', $name)->firstOrFail();
        return view('categorie.show', compact('categorie'));
    }

     public function millesime(){
        $millesime = Millesime::select('millesime', 'annee', DB::raw('COUNT(millesime) as nombre_millesime'))
            ->groupBy('millesime', 'annee')
            ->get();
            
        return view("categorie-millesime", ['millesime' => $millesime]);
    }
    public function storeCategorie(Request $request)
    {
        $nomCategorie = $request->input('nom');
        $nomCategorie = mb_strtolower($nomCategorie);
        $nomCategorie = mb_convert_case($nomCategorie, MB_CASE_TITLE, 'UTF-8');
        $request->merge([
            'nomcategorie' => $nomCategorie
        ]);
        $validated = $request->validate([
            'nomcategorie' => 'required|string|max:150|unique:categorie,nomcategorie', 
            'cat_idcategorie' => 'nullable|integer|exists:categorie,idcategorie' 
        ]);

        try {
            // 2. Création de l'objet
            $categorie = new Categorie();
            
            // IMPORTANT : On sauvegarde la version normalisée (MAJUSCULES) pour garantir l'unicité
            $categorie->nomcategorie = $validated['nomcategorie'];
            
            // Gestion propre du parent (NULL ou ID)
            // Si le champ est vide ou null, on met explicitement NULL pour SQL
            $categorie->cat_idcategorie = $request->input('cat_idcategorie') ?: null;

            // 3. Sauvegarde
            $categorie->save();

            // 4. Réponse JSON pour le JavaScript
            // Le JS attend 'id' et 'nom' pour créer la nouvelle option dans la liste
            return response()->json([
                'id' => $categorie->idcategorie,
                'nom' => $categorie->nomcategorie,
                'message' => 'Catégorie créée avec succès'
            ], 200);

        } catch (\Exception $e) {
            // En cas d'erreur SQL ou autre, on renvoie une erreur 500 visible dans la console
            return response()->json([
                'error' => 'Erreur lors de la sauvegarde : ' . $e->getMessage()
            ], 500);
        }
    }

}
