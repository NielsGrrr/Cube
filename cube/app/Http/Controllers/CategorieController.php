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
        $category = Category::where('name', $name)->firstOrFail();
        return view('categories.show', compact('category'));
    }

     public function millesime(){
        $millesime = Millesime::select('millesime', 'annee', DB::raw('COUNT(millesime) as nombre_millesime'))
            ->groupBy('millesime', 'annee')
            ->get();
            
        return view("categorie-millesime", ['millesime' => $millesime]);
    }
    
}
