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
    protected $joinTable = null;

    protected function getSidebarData()
    {
        // On récupère le nom de la table du modèle enfant (ex: 'velomusculaire' ou 'veloelectrique')
        $instance = new $this->modelClass;
        $table = $instance->getTable();

        // Helper pour construire la requête de base
        $baseQuery = function() use ($table) {
            $q = $this->modelClass::query();
            if ($this->joinTable) {
                // On suppose une jointure sur idarticle
                $q->join($this->joinTable, "{$this->joinTable}.idarticle", '=', "{$table}.idarticle");
            }
            return $q;
        };

        // Si on joint une table, on doit préciser de quelle table vient la colonne (ex: velo.disponibiliteenligne)
        // Sinon, on suppose qu'elle est dans la table du modèle (ex: velo.disponibiliteenligne)
        $targetTable = $this->joinTable ? $this->joinTable : $table;


        $disponibiliteenligne = $baseQuery()
            ->select("{$targetTable}.disponibiliteenligne", DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy("{$targetTable}.disponibiliteenligne")->get();

        $promotion = $baseQuery()
            ->select("{$targetTable}.pourcentpromotion", DB::raw('COUNT(*) as nombre_promotion'))
            ->where("{$targetTable}.pourcentpromotion", '>', 0)
            ->groupBy("{$targetTable}.pourcentpromotion")->get();

        // Pour les jointures, on utilise le nom dynamique de la table
        // ATTENTION : Si on joint déjà param $joinTable, les jointures suivantes s'ajoutent
        
        $categorie = Categorie::select('categorie.idcategorie', 'categorie.nomcategorie', DB::raw("COUNT($table.idarticle) as count"))
            // Ici c'est un peu différent car on part de Categorie.
            // On doit joindre notre table (ex: veloelectrique) à Categorie.
            ->join($table, "$table.idcategorie", '=', 'categorie.idcategorie')
            ->groupBy('categorie.idcategorie', 'categorie.nomcategorie')
            ->get();

        $usage = $baseQuery()
            ->join('usage', 'usage.idusage', '=', "$table.idusage") // idusage est souvent sur la table enfant (ex: velo ou veloelectrique) ? A vérifier. Velo a idusage.
            // Si VeloElectrique a idusage, ok. Sinon il faut utiliser targetTable.
            // Dans le doute, si VeloController utilise VeloMusculaire qui n'a pas idusage (c'est Velo qui l'a), il faudra utiliser targetTable.
            ->select('usage.nomusage', DB::raw('COUNT(*) as nombre_usage'))
            ->groupBy('usage.nomusage')->get();
            
            // Correction pour usage : si idusage est dans 'velo', il faut utiliser targetTable
            // Mais la jointure initiale ci-dessus fait "$table.idusage". Si idusage est dans velo, ça plante.
            // On va assumer que si joinTable est set, les FK principales sont dedans.
            
        // Refaisons $usage proprement avec targetTable
        $usage = $baseQuery()
             ->join('usage', 'usage.idusage', '=', "{$targetTable}.idusage")
             ->select('usage.nomusage', DB::raw('COUNT(*) as nombre_usage'))
             ->groupBy('usage.nomusage')->get();


        $modele = \App\Models\Modele::join($targetTable, "$targetTable.idmodele", '=', 'modele.idmodele')
            // Ici on part de Modele, on joint targetTable (ex: velo).
            // Mais il faut aussi s'assurer qu'on ne compte que les items de notre sous-type (ex: veloelectrique).
            // Donc si targetTable != table, il faut aussi joindre table !
             ->when($this->joinTable, function($q) use ($table, $targetTable) {
                 return $q->join($table, "$table.idarticle", '=', "$targetTable.idarticle");
             })
            ->select('modele.idmodele', 'modele.nommodele', DB::raw("COUNT($table.idarticle) as nombre_modeles"))
            ->groupBy('modele.idmodele', 'modele.nommodele')
            ->get();

        $millesime = \App\Models\Millesime::join($targetTable, "$targetTable.idmillesime", '=', 'millesime.idmillesime')
             ->when($this->joinTable, function($q) use ($table, $targetTable) {
                 return $q->join($table, "$table.idarticle", '=', "$targetTable.idarticle");
             })
            ->select('millesime.annee', DB::raw("COUNT($table.idarticle) as nombre_millesime"))
            ->groupBy('millesime.annee')->get();

        $effets = \App\Models\Couleur::select('effetpeinture', DB::raw("COUNT($targetTable.idcouleur) as nombre_couleurs"))
            ->join($targetTable, "$targetTable.idcouleur", '=', 'couleur.idcouleur')
             ->when($this->joinTable, function($q) use ($table, $targetTable) {
                 return $q->join($table, "$table.idarticle", '=', "$targetTable.idarticle");
             })
            ->groupBy('effetpeinture')->get();

        $NomAsc = $baseQuery()->select("{$targetTable}.nomarticle")->orderBy("{$targetTable}.nomarticle", 'asc')->get();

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
