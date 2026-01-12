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
        $request->nom = strtoupper($request->nom);
        $request->validate(['nom' => 'required|string|max:100|unique:modele,nommodele']);

        $modele = new Modele();
        $modele->nommodele = $request->nom;
        $modele->save();

        return response()->json([
            'id' => $modele->idmodele, 
            'nom' => $request->nom
        ]);
    }
}
