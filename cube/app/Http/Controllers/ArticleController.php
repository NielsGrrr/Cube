<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Categorie;
use Illuminate\Support\Facades\DB;

abstract class ArticleController extends Controller
{
    // Propriétés que les enfants devront définir
    protected $modelClass;
    protected $viewName;
    protected $itemsKey;
    protected $relations = [];

    protected function appliquerFiltres($query, Request $request)
    {
        if ($request->has('disponibilite')) {
            $query->whereIn('disponibiliteenligne', $request->disponibilite);
        }

        if ($request->has('promotion')) {
            $query->whereIn('pourcentpromotion', $request->promotion);
        }

        if ($request->has('categorie_filtre')) {
            $query->whereIn('idcategorie', $request->categorie_filtre);
        }

        if ($request->has('usage')) {
            $query->whereHas('usage', function ($q) use ($request) {
                $q->whereIn('nomusage', $request->usage);
            });
        }

        if ($request->has('modele')) {
            $query->whereIn('idmodele', $request->modele);
        }

        if ($request->has('millesime')) {
            $query->whereHas('millesime', function ($q) use ($request) {
                $q->whereIn('annee', $request->millesime);
            });
        }

        return $query;
    }

    protected function appliquerTri($query, Request $request)
    {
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
        return $query;
    }

    public function index(Request $request)
    {
        $query = $this->modelClass::query();

        if ($request->has('categorie')) {
            $categorieId = $request->get('categorie');
            $sousCategories = Categorie::where('cat_idcategorie', $categorieId)
                ->pluck('idcategorie')
                ->toArray();

            $categoriesIds = array_merge([$categorieId], $sousCategories);
            $query->whereIn('idcategorie', $categoriesIds);
        }

        $this->appliquerFiltres($query, $request);
        $this->appliquerTri($query, $request);

        $items = $query->with($this->relations)->get();

        $data = $this->getSidebarData();

        return view($this->viewName, array_merge([$this->itemsKey => $items], $data));
    }

    protected function getSidebarData()
    {
        // On récupère le nom de la table du modèle enfant (ex: 'velomusculaire' ou 'veloelectrique')
        $instance = new $this->modelClass;
        $table = $instance->getTable();

        $disponibiliteenligne = $this->modelClass::select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')->get();

        $promotion = $this->modelClass::select('pourcentpromotion', DB::raw('COUNT(*) as nombre_promotion'))
            ->where('pourcentpromotion', '>', 0)
            ->groupBy('pourcentpromotion')->get();

        // Pour les jointures, on utilise le nom dynamique de la table
        $categorie = Categorie::select('categorie.idcategorie', 'categorie.nomcategorie', DB::raw("COUNT($table.idarticle) as count"))
            ->join($table, "$table.idcategorie", '=', 'categorie.idcategorie')
            ->groupBy('categorie.idcategorie', 'categorie.nomcategorie')
            ->get();

        $usage = $this->modelClass::join('usage', 'usage.idusage', '=', "$table.idusage")
            ->select('usage.nomusage', DB::raw('COUNT(*) as nombre_usage'))
            ->groupBy('usage.nomusage')->get();

        $modele = \App\Models\Modele::join($table, "$table.idmodele", '=', 'modele.idmodele')
            ->select('modele.idmodele', 'modele.nommodele', DB::raw("COUNT($table.idarticle) as nombre_modeles"))
            ->groupBy('modele.idmodele', 'modele.nommodele')
            ->get();

        $millesime = \App\Models\Millesime::join($table, "$table.idmillesime", '=', 'millesime.idmillesime')
            ->select('millesime.annee', DB::raw("COUNT($table.idarticle) as nombre_millesime"))
            ->groupBy('millesime.annee')->get();

        $effets = \App\Models\Couleur::select('effetpeinture', DB::raw("COUNT($table.idcouleur) as nombre_couleurs"))
            ->join($table, "$table.idcouleur", '=', 'couleur.idcouleur')
            ->groupBy('effetpeinture')->get();

        $NomAsc = $this->modelClass::select('nomarticle')->orderBy('nomarticle', 'asc')->get();

        return [
            'disponibiliteenligne' => $disponibiliteenligne,
            'promotion' => $promotion,
            'categorie' => $categorie,
            'usage' => $usage,
            'modele' => $modele,
            'millesime' => $millesime,
            'effets' => $effets,
            'NomAsc' => $NomAsc,
        ];
    }
}
