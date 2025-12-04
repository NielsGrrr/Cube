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

   
}
