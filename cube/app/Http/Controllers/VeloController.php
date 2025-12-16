<?php

namespace App\Http\Controllers;

use App\Models\Velo;
use App\Models\Categorie;
use App\Models\Millesime;
use App\Models\Couleur;
use App\Models\Usage;
use App\Models\Motcle;

use App\Models\Modele;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VeloController extends Controller
{
    //Afficher la liste des vélos 
    public function index(Request $request){
        $velo = Velo::query();
        if ($request->has('categorie')) {
                $categorieId = $request->get('categorie');
                $sousCategories = Categorie::where('cat_idcategorie', $categorieId)
                    ->pluck('idcategorie')
                    ->toArray();
                
                $categoriesIds = array_merge([$categorieId], $sousCategories);
                
                $velo->whereIn('idcategorie', $categoriesIds);
            }
        
            $sort = $request->get('tri', 'default');

            switch ($sort) {
            case 'nom_asc':
                $velo->orderBy('nomarticle', 'asc');
                break;
            case 'nom_desc':
                $velo->orderBy('nomarticle', 'desc');
                break;
            case 'prix_asc':
                $velo->orderBy('prix', 'asc');
                break;
            case 'prix_desc':
                $velo->orderBy('prix', 'desc');
                break;
            case 'ref_asc':
                $velo->orderBy('reference', 'asc');
                break;
            default:
                $velo->orderBy('idarticle', 'desc'); 
                break;
            }

            $velos = $velo->with(['categorie', 'millesime', 'couleur', 'modele', 'usage'])->get();
            
        $disponibiliteenligne = Velo::select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')
            ->get();
        
            
        $categorie = Categorie::select(
            'categorie.cat_idcategorie','categorie.idcategorie', 
            'categorie.nomcategorie', 
            DB::raw('COUNT(DISTINCT velo.idcategorie) as count')
        )
        ->leftJoin('categorie as sous_categorie', 'sous_categorie.cat_idcategorie', '=', 'categorie.idcategorie')
        ->join('velo', function($join) {
            $join->on('velo.idcategorie', '=', 'categorie.idcategorie')
                 ->orOn('velo.idcategorie', '=', 'sous_categorie.idcategorie');
        })
        ->where(function($velo) {
            $velo->where('categorie.cat_idcategorie', '=', 2)
                  ->orWhere('categorie.idcategorie', '=', 2);
        })
        ->groupBy('categorie.cat_idcategorie','categorie.idcategorie', 'categorie.nomcategorie')
        ->get();

        $effets = Couleur::select('effetpeinture', DB::raw('COUNT(velo.idcouleur) as nombre_couleurs'))
            ->join('velo', 'velo.idcouleur', '=', 'couleur.idcouleur')
            ->groupBy('effetpeinture')
            ->get();

        $modele = Modele::select('nommodele', DB::raw('COUNT(modele.idmodele) as nombre_modeles'))
        ->join('velo', 'velo.idmodele', '=', 'modele.idmodele')
        ->groupBy('modele.nommodele')
        ->get();   

            

        

        $NomAsc = Velo::select('nomarticle')
            ->orderBy('nomarticle', 'asc')
            ->get();

        $millesime = Millesime::select('millesime.annee', DB::raw('COUNT(millesime) as nombre_millesime'))
            ->join('velo', 'velo.idmillesime', '=', 'millesime.idmillesime')
            ->groupBy('millesime', 'millesime.annee')
            ->get();  
            
            
        $usage = Velo::select('usage.nomusage','velo.idusage', DB::raw('COUNT(*) as nombre_usage'))
        ->join('usage', 'usage.idusage', '=', 'velo.idusage')
        ->groupBy('usage.nomusage', 'velo.idusage')
        ->get();

        $promotion = Velo::select('velo.pourcentpromotion', DB::raw('COUNT(velo.idarticle) as nombre_promotion'))
        ->where('velo.pourcentpromotion', '>', 0) 
        ->groupBy('velo.pourcentpromotion')
        ->get();
        
        return view("velo-list", [
            'velos' => $velos,
            'disponibiliteenligne' => $disponibiliteenligne,
            'categorie' => $categorie,
            'effets' => $effets,
            'millesime' => $millesime,
            'NomAsc' => $NomAsc,
            'modele' => $modele,
            'usage' => $usage,
            'promotion' => $promotion,
        ]);
    }

   public function showByCategory($id, Request $request) {
        $sousCategories = Categorie::where('cat_idcategorie', $id)->pluck('idcategorie')->toArray();
        $categoriesIds = array_merge([$id], $sousCategories);

        $velo = Velo::query();
        $velo->whereIn('idcategorie', $categoriesIds);

        $sort = $request->get('tri', 'default');
        
        switch ($sort) {
            case 'nom_asc':
                $velo->orderBy('nomarticle', 'asc');
                break;
            case 'nom_desc':
                $velo->orderBy('nomarticle', 'desc');
                break;
            case 'prix_asc':
                $velo->orderBy('prix', 'asc');
                break;
            default:
                $velo->orderBy('idarticle', 'desc'); 
                break;
        }
        
        
        $disponibiliteenligne = Velo::whereIn('idcategorie', $categoriesIds)        
            ->select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')
            ->get();

        $categorie = Categorie::select('categorie.idcategorie','cat_idcategorie', 'nomcategorie', DB::raw('COUNT(*) as count'))
            ->leftJoin('velo', 'velo.idcategorie', '=', 'categorie.idcategorie')
            ->whereIn('categorie.idcategorie', $sousCategories)
            ->groupBy('categorie.idcategorie', 'categorie.nomcategorie','categorie.idcategorie')
            ->get();
            
        $millesime = Millesime::select('millesime', 'annee', DB::raw('COUNT(millesime) as nombre_millesime'))
            ->join('velo', 'velo.idmillesime', '=', 'millesime.idmillesime')
            ->whereIn('velo.idcategorie', $categoriesIds)
            ->groupBy('millesime', 'annee')
            ->get();  

        $effets = Couleur::select('effetpeinture', DB::raw('COUNT(velo.idcouleur) as nombre_couleurs'))
            ->join('velo', 'velo.idcouleur', '=', 'couleur.idcouleur')
            ->whereIn('velo.idcategorie', $categoriesIds)
            ->groupBy('effetpeinture')
            ->get();

        $modele = Modele::select('nommodele', DB::raw('COUNT(modele.idmodele) as nombre_modeles'))
            ->join('velo', 'velo.idmodele', '=', 'modele.idmodele')
            ->whereIn('velo.idcategorie', $categoriesIds)
            ->groupBy('modele.nommodele')
            ->get();

        $usage = Velo::select('usage.nomusage', 'velo.idusage', DB::raw('COUNT(*) as nombre_usage'))
            ->join('usage', 'usage.idusage', '=', 'velo.idusage')
            ->whereIn('velo.idcategorie', $categoriesIds) 
            ->groupBy('usage.nomusage', 'velo.idusage')
            ->get();

        $promotion = Velo::select('velo.pourcentpromotion', DB::raw('COUNT(velo.idarticle) as nombre_promotion'))
            ->where('velo.pourcentpromotion', '>', 0) 
            ->whereIn('velo.idcategorie', $categoriesIds) 
            ->groupBy('velo.pourcentpromotion')
            ->get();

        $velos = $velo->with(['categorie', 'millesime', 'couleur', 'modele', 'usage'])->get(); 

        return view("velo-list", [
            'velos' => $velos,
            'disponibiliteenligne' => $disponibiliteenligne,
            'categorie' => $categorie,
            'millesime' => $millesime,
            'effets' => $effets,
            'modele' => $modele,
            'usage' => $usage,       
            'promotion' => $promotion 
        ]);
    } 

    public function disponibilite(){
        $disponibiliteenligne = Velo::select('disponibiliteenligne', DB::raw('COUNT(disponibiliteenligne) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')
            ->get();
            
        return view("velo-disponibiliteenligne", ['disponibiliteenligne' => $disponibiliteenligne]);
    }

    public function prix(){
        $prix = Velo::select('prix')
            ->groupBy('prix')
            ->get();
            
        return view("velo-prix", ['prix' => $prix]);
    }

    public function create(Request $request){
        $velo = new Velo();
        
    }

    public function search(Request $request)
    {
        $velo = $request->input('q');

        if (!$velo) {
            return redirect()->back();
        }

        $resultats = Velo::where(function($q) use ($velo) {
            $q->where('nomarticle', 'ILIKE', "%{$velo}%") 
            ->orWhere('description', 'ILIKE', "%{$velo}%");
        })
        ->orWhereHas('motcles', function($q) use ($velo) {
            $q->where('nommotcle', 'ILIKE', "%{$velo}%");
        })
        ->get();

        return view('search-results', [
            'articles' => $resultats,
            'searchQuery' => $velo
        ]);
    }
}