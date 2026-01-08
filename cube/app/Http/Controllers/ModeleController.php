<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Velo;
use App\Models\Categorie;
use App\Models\Millesime;
use App\Models\Couleur;
use App\Models\Modele;


use Illuminate\Support\Facades\DB;

class ModeleController extends Controller
{
        public function index(){

           
            }

        public function FoncModele(){

            $modele = Modele::select('nommodele', DB::raw('COUNT(modele.idmodele) as nombre_modeles'))
            ->join('velo', 'velo.idmodele', '=', 'modele.idmodele')
            ->groupBy('modele.nommodele')
            ->get();   
    


            return view("modele", [ 'modele' => $modele]);
        }

   public function storeModele(Request $request)
    {
        $request->nom = mb_ucfirst($request->nom);
        $request->validate(['nom' => 'required|string|max:100|unique:modele,nommodele']);

        // 1. Calcul de l'ID manuellement (Sécurité si pas d'auto-incrément)
        $maxId = DB::table('modele')->max('idmodele');
        $newId = $maxId ? $maxId + 1 : 1;

        // 2. Insertion
        // ATTENTION : Vérifiez bien que votre colonne s'appelle 'nommodele' dans la BDD !
        // Si c'est 'libelle' ou 'nom', changez-le ci-dessous.
        DB::table('modele')->insert([
            'idmodele'  => $newId,
            'nommodele' => $request->nom 
        ]);

        // 3. Réponse JSON pour le Javascript
        return response()->json([
            'id' => $newId, 
            'nom' => $request->nom
        ]);
    }
}
