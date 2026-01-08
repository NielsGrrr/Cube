<?php

namespace App\Http\Controllers;

use App\Models\Velo;
use App\Models\Categorie;
use App\Models\Millesime;
use App\Models\Couleur;
use App\Models\Usage;
use App\Models\Modele;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VeloController extends Controller
{
    //-------Fonction pour appliquer les filtres-----------------------/

    private function appliquerFiltres($query, Request $request)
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

    //-------------Fonction pour les tris (il faut l'afficher dans une view je crois)------/
    private function appliquerTri($query, Request $request)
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
        $velo = Velo::query();

        if ($request->has('categorie')) {
            $categorieId = $request->get('categorie');
            $sousCategories = Categorie::where('cat_idcategorie', $categorieId)
                ->pluck('idcategorie')
                ->toArray();

            $categoriesIds = array_merge([$categorieId], $sousCategories);
            $velo->whereIn('idcategorie', $categoriesIds);
        }

        //-------------------On applique les filtres et les tris-----/
        $this->appliquerFiltres($velo, $request);
        $this->appliquerTri($velo, $request);


        // ------------------Récupération des vélos filtés--------------------/
        $velos = $velo->with(['categorie', 'millesime', 'couleur', 'modele', 'usage', 'article.photos'])->get();


        $disponibiliteenligne = Velo::select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')->get();

        $promotion = Velo::select('pourcentpromotion', DB::raw('COUNT(*) as nombre_promotion'))
            ->where('pourcentpromotion', '>', 0)
            ->groupBy('pourcentpromotion')->get();

        $categorie = Categorie::select('categorie.idcategorie', 'categorie.nomcategorie', DB::raw('COUNT(velo.idarticle) as count'))
            ->join('velo', 'velo.idcategorie', '=', 'categorie.idcategorie')
            ->groupBy('categorie.idcategorie', 'categorie.nomcategorie')
            ->get();

        $usage = Velo::join('usage', 'usage.idusage', '=', 'velo.idusage')
            ->select('usage.nomusage', DB::raw('COUNT(*) as nombre_usage'))
            ->groupBy('usage.nomusage')->get();

        $modele = Modele::join('velo', 'velo.idmodele', '=', 'modele.idmodele')
            ->select('modele.idmodele', 'modele.nommodele', DB::raw('COUNT(velo.idarticle) as nombre_modeles'))
            ->groupBy('modele.idmodele', 'modele.nommodele')
            ->get();

        $millesime = Millesime::join('velo', 'velo.idmillesime', '=', 'millesime.idmillesime')
            ->select('millesime.annee', DB::raw('COUNT(velo.idarticle) as nombre_millesime'))
            ->groupBy('millesime.annee')->get();

        $effets = Couleur::select('effetpeinture', DB::raw('COUNT(velo.idcouleur) as nombre_couleurs'))
            ->join('velo', 'velo.idcouleur', '=', 'couleur.idcouleur')
            ->groupBy('effetpeinture')->get();

        $NomAsc = Velo::select('nomarticle')->orderBy('nomarticle', 'asc')->get();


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


private function getSeoLibrary()
    {
        return [
            // --- CIBLAGE PAR ID (Exemple ID 58) ---
            58 => '
                <div class="seo-box sub-box">
                    <h4>Gamme Performance & Compétition</h4>
                    <p>Vous êtes sur la catégorie Performance (ID 58). Ici, chaque gramme compte. Retrouvez nos vélos en carbone conçus pour l\'aérodynamisme et la vitesse pure.</p>
                </div>',

            // --- CIBLAGE PAR NOM : VÉLO ÉLECTRIQUE ---
            'Vélo électrique' => [
                'global_text' => '
                    <div class="seo-box main-box">
                        <h3>Pourquoi passer à l\'électrique ?</h3>
                        <p>Le vélo à assistance électrique (VAE) révolutionne vos déplacements. Fini la transpiration avant d\'arriver au travail et les côtes insurmontables !</p>
                    </div>',
                
                'sub_categories' => [
                    'VTT' => '
                        <div class="seo-box sub-box">
                            <h4>Le VTT Électrique : Sport et Plaisir</h4>
                            <p>Avec un VTT électrique, grimpez les côtes impossibles et profitez deux fois plus des descentes.</p>
                        </div>',
                    'Ville' => '
                        <div class="seo-box sub-box">
                            <h4>Le Vélo de Ville Électrique</h4>
                            <p>Position droite, confort et praticité. Parfait pour aller au travail sans transpirer.</p>
                        </div>'
                ]
            ],

            // --- CIBLAGE PAR NOM : VÉLO CLASSIQUE ---
            'Vélo' => [
                'global_text' => '
                    <div class="seo-box main-box">
                        <h3>Tout savoir sur l\'univers du Vélo</h3>
                        <p>Que vous soyez un cycliste urbain ou un sportif accompli, bien choisir son vélo est essentiel.</p>
                    </div>',
                'sub_categories' => [
                    'Route' => '
                        <div class="seo-box sub-box">
                            <h4>Le Vélo de Route</h4>
                            <p>Conçu pour la vitesse et la performance sur le bitume.</p>
                        </div>',
                    'VTT' => '
                         <div class="seo-box sub-box">
                            <h4>Le VTT Musculaire</h4>
                            <p>Pour les puristes qui veulent ressentir le terrain.</p>
                        </div>'
                ]
            ]
        ];
    }
   
    private function generateSeoContent($currentCategory)
    {
        if (!$currentCategory) return null;

        $library = $this->getSeoLibrary();
        $finalHtml = '';

        // 1. VARIABLES UTILES
        $id = $currentCategory->idcategorie; // L'ID (ex: 58)
        $catName = $currentCategory->nomcategorie; // Le Nom (ex: Performance)
        // On sécurise le parent au cas où on est tout en haut
        $parentName = $currentCategory->parent ? $currentCategory->parent->nomcategorie : null;


        // =========================================================
        // PRIORITÉ 1 : EST-CE QU'IL Y A UN TEXTE POUR CET ID PRÉCIS ?
        // =========================================================
        if (isset($library[$id])) {
            // Si on trouve la clé "58", on l'ajoute direct
            $finalHtml .= $library[$id];
        }


        // =========================================================
        // PRIORITÉ 2 : LOGIQUE PAR NOM (FAMILLE)
        // =========================================================
        
        // A. Si on est sur une catégorie PARENTE connue par son nom (ex: Vélo électrique)
        // ET qu'on n'a pas déjà mis de texte par ID (pour éviter les doublons si vous voulez)
        if (isset($library[$catName]) && empty($finalHtml)) {
            if (is_array($library[$catName])) {
                $finalHtml .= $library[$catName]['global_text'];
            } else {
                $finalHtml .= $library[$catName]; // Cas où c'est juste un texte simple
            }
        }

        // B. Si on est sur une SOUS-CATÉGORIE (ex: VTT enfant de Vélo élec)
        elseif ($parentName && isset($library[$parentName]) && is_array($library[$parentName])) {
            
            // On ajoute le texte du PARENT (ex: Intro Vélo élec)
            // (Optionnel : commentez cette ligne si vous voulez juste le texte de l'enfant)
            $finalHtml .= $library[$parentName]['global_text'];

            // On regarde si l'enfant est défini dans 'sub_categories' du parent
            if (isset($library[$parentName]['sub_categories'][$catName])) {
                $finalHtml .= $library[$parentName]['sub_categories'][$catName];
            }
        }

        return $finalHtml;
    }


    //--------- PAGE PAR CATEGORIE ------------------/
    public function showByCategory($id, Request $request)
    {
        $sousCategories = Categorie::where('cat_idcategorie', $id)->pluck('idcategorie')->toArray();
        $categoriesIds = array_merge([$id], $sousCategories);

        $velo = Velo::query();
        $velo->whereIn('idcategorie', $categoriesIds);

        $this->appliquerFiltres($velo, $request);
        $this->appliquerTri($velo, $request);

        $velos = $velo->with(['categorie', 'millesime', 'couleur', 'modele', 'usage'])->get();


        $disponibiliteenligne = Velo::whereIn('idcategorie', $categoriesIds)
            ->select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')->get();

        $promotion = Velo::whereIn('idcategorie', $categoriesIds)
            ->where('pourcentpromotion', '>', 0)
            ->select('pourcentpromotion', DB::raw('COUNT(*) as nombre_promotion'))
            ->groupBy('pourcentpromotion')->get();

        $categorie = Categorie::whereIn('categorie.idcategorie', $sousCategories)
            ->leftJoin('velo', 'velo.idcategorie', '=', 'categorie.idcategorie')
            ->select('categorie.idcategorie', 'categorie.nomcategorie', DB::raw('COUNT(velo.idarticle) as count'))
            ->groupBy('categorie.idcategorie', 'categorie.nomcategorie')
            ->get();

        $millesime = Millesime::join('velo', 'velo.idmillesime', '=', 'millesime.idmillesime')
            ->whereIn('velo.idcategorie', $categoriesIds)
            ->select('millesime.annee', DB::raw('COUNT(velo.idarticle) as nombre_millesime'))
            ->groupBy('millesime.annee')->get();

        $modele = Modele::join('velo', 'velo.idmodele', '=', 'modele.idmodele')
            ->whereIn('velo.idcategorie', $categoriesIds)
            ->select('modele.idmodele', 'modele.nommodele', DB::raw('COUNT(velo.idarticle) as nombre_modeles'))
            ->groupBy('modele.idmodele', 'modele.nommodele')
            ->get();

        $usage = Velo::join('usage', 'usage.idusage', '=', 'velo.idusage')
            ->whereIn('velo.idcategorie', $categoriesIds)
            ->select('usage.nomusage', DB::raw('COUNT(*) as nombre_usage'))
            ->groupBy('usage.nomusage')->get();

        $effets = Couleur::join('velo', 'velo.idcouleur', '=', 'couleur.idcouleur')
            ->whereIn('velo.idcategorie', $categoriesIds)
            ->select('effetpeinture', DB::raw('COUNT(velo.idcouleur) as nombre_couleurs'))
            ->groupBy('effetpeinture')->get();


        $currentCategory = Categorie::with('parent')->find($id);

        $seoContent = $this->generateSeoContent($currentCategory);


        return view("velo-list", [
            'velos' => $velos,
            'disponibiliteenligne' => $disponibiliteenligne,
            'categorie' => $categorie,
            'millesime' => $millesime,
            'effets' => $effets,
            'modele' => $modele,
            'usage' => $usage,
            'seoContent' => $seoContent,
            'promotion' => $promotion
        ]);
    }


    public function disponibilite()
    {
        $disponibiliteenligne = Velo::select('disponibiliteenligne', DB::raw('COUNT(disponibiliteenligne) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')->get();
        return view("velo-disponibiliteenligne", ['disponibiliteenligne' => $disponibiliteenligne]);
    }

    public function prix()
    {
        $prix = Velo::select('prix')->groupBy('prix')->get();
        return view("velo-prix", ['prix' => $prix]);
    }

    public function store(Request $request)
    {
        // 1. Validation stricte selon votre structure SQL
        $request->validate([
            // Clés étrangères (ids)
            'idmateriau' => 'required|integer',
            'idcouleur' => 'required|integer',
            'idtaille' => 'required|integer',
            'idmodele' => 'required|integer',
            'idmillesime' => 'required|integer',
            'idcategorie' => 'required|integer',

            'qtestock' => 'required|integer',
            'pourcentpromotion' => 'nullable|integer',

            // Données du vélo
            'reference' => 'required|string|max:20',
            'nomarticle' => 'required|string|max:100',
            'prix' => 'required|numeric',
            'poids' => 'required|numeric',
            'description' => 'nullable|string',

            // Image
            'image' => 'nullable|image|max:2048',
        ]);

        // 2. Enregistrement sécurisé (Transaction)
        DB::transaction(function () use ($request) {

            $idGenere = DB::table('article')->insertGetId(
                [
                    'nomarticle' => $request->input('nomarticle'),
                    'prix' => $request->input('prix'),
                    'poids' => $request->input('poids'),
                    'reference' => $request->input('reference'),
                    'disponibiliteenligne' => $request->has('disponibiliteenligne'),
                    'idcategorie' => $request->input('idcategorie'),
                    'qtestock' => $request->input('qtestock'),
                    'pourcentpromotion' => $request->input('pourcentpromotion')
                ],
                'idarticle' // On dit à Laravel : "Récupère-moi la colonne idarticle, pas id"
            );
            $velo = new Velo();

            // --- A. Données obligatoires ---
            // Note : Si 'idarticle' n'est pas auto-incrémenté, il faut le générer ici !
            // Exemple : $velo->idarticle = Article::max('idarticle') + 1;

            $velo->idmateriau = $request->input('idmateriau');
            $velo->idcouleur = $request->input('idcouleur');
            $velo->idtaille = $request->input('idtaille');
            $velo->idmodele = $request->input('idmodele');
            $velo->idmillesime = $request->input('idmillesime');
            $velo->idcategorie = $request->input('idcategorie');

            $velo->qtestock = $request->input('qtestock');
            $velo->pourcentpromotion = $request->input('pourcentpromotion');

            $velo->reference = $request->input('reference');
            $velo->nomarticle = $request->input('nomarticle');
            $velo->prix = $request->input('prix');
            $velo->poids = $request->input('poids');
            $velo->description = $request->input('description');

            // Gestion de la case à cocher (booléen)
            $velo->disponibiliteenligne = $request->has('disponibiliteenligne');

            // Votre table n'a pas de colonne 'stock' ni 'promotion' dans le CREATE TABLE fourni,
            // mais si elles existent :
            // $velo->promotion = $request->input('promotion');

            $velo->idarticle = $idGenere;
            $velo->save();

            // --- B. Gestion de la Photo (Table 'photo' séparée) ---
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('velos', 'public');
                $url = 'storage/' . $path;

                DB::table('photo')->insert([
                    'idarticle' => $velo->idarticle, // Lien via l'ID du vélo créé
                    'lienphoto' => $url
                ]);
            }
        });

        return redirect('/admin/velos')->with('status', 'Vélo ajouté avec succès !');
    }




  






    //-------SEARCH---------------------------/
    public function search(Request $request)
    {
        $q = $request->input('q');

        if (!$q) {
            return redirect()->back();
        }

        $resultats = Velo::where(function ($query) use ($q) {
            $query->where('nomarticle', 'ILIKE', "%{$q}%")
                ->orWhere('description', 'ILIKE', "%{$q}%");
        })
            ->orWhereHas('motcles', function ($query) use ($q) {
                $query->where('nommotcle', 'ILIKE', "%{$q}%");
            })
            ->get();

        return view('search-results', [
            'articles' => $resultats,
            'searchQuery' => $q
        ]);
    }
    public function update(Request $request, $id)
    {
        $velo = Velo::find($id);
        $velo->update($request->all());
        return redirect('/admin/velos')->with('status', 'Vélo modifié avec succès !');
    }

    public function delete($id)
    {
        $velo = Velo::find($id);
        $velo->delete();
        return redirect('/admin/velos')->with('status', 'Vélo supprimé avec succès !');
    }
}