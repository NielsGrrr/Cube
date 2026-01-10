<?php

namespace App\Http\Controllers;
use App\Models\Categorie;
use App\Models\Millesime;
use App\Models\Couleur;
use App\Models\VeloElectrique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VeloElectriqueController extends Controller
{
    public function index(Request $request)
    {
        $query = VeloElectrique::query(); 

        if ($request->has('categorie')) {
        $categorieId = $request->get('categorie');
        $sousCategories = Categorie::where('cat_idcategorie', $categorieId)
            ->pluck('idcategorie')
            ->toArray();
        
        $categoriesIds = array_merge([$categorieId], $sousCategories);
        
        $query->whereIn('idcategorie', $categoriesIds);
        
        }

        $sort = $request->get('tri', 'default');

        switch ($sort) {
            case 'nom_asc':
                $query->orderBy('nomarticle', 'asc');
                break;
            case 'nom_desc':
                $query->orderBy('nomarticle', 'desc');
                break;
            case 'prix_asc':
                $query->orderBy('prix', 'asc');
                break;
            case 'prix_desc':
                $query->orderBy('prix', 'desc');
                break;
            case 'ref_asc':
                $query->orderBy('reference', 'asc');
                break;
            default:
                $query->orderBy('idarticle', 'desc'); 
                break;
        }

      
        $velosElectriques = $query->with(['categorie', 'millesime', 'couleur', 'article.photos'])->get();


   

        $disponibiliteenligne = VeloElectrique::select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')
            ->get();

       
        $categorie = Categorie::select(
        'categorie.idcategorie as cat_idcategorie', 
        'categorie.nomcategorie', 
        DB::raw('COUNT(veloelectrique.idarticle) as count'))
        ->leftJoin('categorie as sous_categorie', 'sous_categorie.cat_idcategorie', '=', 'categorie.idcategorie')
        ->join('veloelectrique', function($join) {
            $join->on('veloelectrique.idcategorie', '=', 'categorie.idcategorie')
                ->orOn('veloelectrique.idcategorie', '=', 'sous_categorie.idcategorie');
        })
        ->where(function($query) {
            $query->where('categorie.cat_idcategorie', '=', 3)
                ->orWhere('categorie.idcategorie', '=', 3);
        })
        ->groupBy('categorie.idcategorie', 'categorie.nomcategorie')
        ->get();

        $effets = Couleur::select('effetpeinture', DB::raw('COUNT(veloelectrique.idcouleur) as nombre_couleurs'))
            ->join('veloelectrique', 'veloelectrique.idcouleur', '=', 'couleur.idcouleur')
            ->groupBy('effetpeinture')
            ->get();

        $millesime = Millesime::select('millesime.annee', DB::raw('COUNT(millesime.idmillesime) as nombre_millesime'))
            ->join('veloelectrique', 'veloelectrique.idmillesime', '=', 'millesime.idmillesime')
            ->groupBy('millesime.idmillesime','millesime.annee')
            ->get();   

        return view('velo-electrique-list', [
            'velosElectriques' => $velosElectriques,
            'disponibiliteenligne' => $disponibiliteenligne,
            'categorie' => $categorie,
            'effets' => $effets,
            'millesime' => $millesime
        ]);
    }
}