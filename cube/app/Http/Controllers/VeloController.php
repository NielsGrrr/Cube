<?php

namespace App\Http\Controllers;

use App\Models\Velo;
use App\Models\VeloMusculaire;
use App\Models\VeloElectrique;
use App\Models\Categorie;
use App\Models\Millesime;
use App\Models\Couleur;
use App\Models\Usage;
use App\Models\Modele;
use App\Models\Photo;
use App\Models\Estcaracterisepar;
use App\Models\Cadre;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\VeloService;
use App\Dto\VeloData;
use App\Http\Requests\StoreVeloRequest;

class VeloController extends ArticleController
{

    protected $modelClass = Velo::class;
    protected $viewName = 'velo-list';
    protected $itemsKey = 'velos';
    protected $relations = ['categorie', 'millesime', 'couleur', 'modele', 'usage', 'article.photos'];


    protected $seoService;

    public function __construct(SeoService $seoService, private VeloService $veloService)
    {
        $this->seoService = $seoService;
    }

    // Les méthodes appliquerFiltres et appliquerTri sont héritées de ArticleController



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

        $seoContent = $this->seoService->generateSeoContent($currentCategory);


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

    public function store(StoreVeloRequest $request)
    {
        $data = VeloData::fromRequest($request);

        $velo = $this->veloService->createVelo($data);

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
            ->orWhereHas('Categorie', function ($query) use ($q) {
                $query->where('nomcategorie', 'ILIKE', "%{$q}%");
            })

            ->get();

        return view('search-results', [
            'articles' => $resultats,
            'searchQuery' => $q
        ]);
    }
    public function update(Request $request, $id)
    {
        // 1. Validation
        $request->validate([
            'nomarticle' => 'required|string|max:255',
            'reference' => 'required|string|max:50',
            'prix' => 'required|numeric|min:0',
            'poids' => 'required|numeric|min:0',
            'qtestock' => 'required|integer|min:0',
            'idmodele' => 'required|exists:modele,idmodele',
            'idmillesime' => 'required|exists:millesime,idmillesime',
            'nommateriau' => 'required|string',
            'formecadre' => 'required|string',
            
            'idcouleur' => 'required|array',
            'idcouleur.*' => 'integer|exists:couleur,idcouleur',
            
            'idcategorie' => 'required|exists:categorie,idcategorie',
            'tailles' => 'required|array',
            'tailles.*' => 'integer|exists:taille,idtaille',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $velo = Velo::findOrFail($id);
        $article = $velo->article;

        // Résolution de l'ID Matériau
        $cadre = Cadre::where('nommateriau', $request->input('nommateriau'))
                                  ->where('formecadre', $request->input('formecadre'))
                                  ->first();

        if (!$cadre) {
            return back()->withErrors(['materiau' => "La combinaison Matériau/Forme n'existe pas."])->withInput();
        }

        DB::transaction(function () use ($request, $velo, $article, $cadre) {
            // 2. Update Article
            $article->update([
                'nomarticle' => $request->input('nomarticle'),
                'reference' => $request->input('reference'),
                'prix' => $request->input('prix'),
                'poids' => $request->input('poids'),
                'qtestock' => $request->input('qtestock'),
                'description' => $request->input('description'),
                'disponibiliteenligne' => $request->has('disponibiliteenligne'),
            ]);

            // 3. Update Velo & Corresponda (FK Handling)
            // On diffère la vérification des clés étrangères à la fin de la transaction (PostgreSQL only)
            DB::statement('SET CONSTRAINTS ALL DEFERRED');

            $couleurs = $request->input('idcouleur');
            
            // On met à jour le vélo
            $velo->update([
                'reference' => $request->input('reference'), // Keep reference in sync
                'idmodele' => $request->input('idmodele'),
                'idmillesime' => $request->input('idmillesime'),
                'idmateriau' => $cadre->idmateriau,
                'idcouleur' => $couleurs[0] ?? null, // On garde la première comme principale
                'idcategorie' => $request->input('idcategorie'),
                'idtaille' => $request->input('tailles')[0] ?? null,
            ]);

            // ON MET À JOUR LES LIGNES CORRESPONDA (au lieu de supprimer)
            // Elles doivent pointer vers les nouvelles valeurs du vélo
            CorrespondA::where('idarticle', $velo->idarticle)->update([
                'idmateriau' => $velo->idmateriau,
                'idcouleur' => $velo->idcouleur,
                'idtaille' => $velo->idtaille
            ]);

            // 4. Sync Tailles & Couleurs
            // On détache tout d'abord
            $velo->tailles()->detach();
            
            $tailles = $request->input('tailles');
            
            // On recrée les combinaisons
            foreach($tailles as $tailleId) {
                foreach($couleurs as $couleurId) {
                    $velo->tailles()->attach($tailleId, [
                        'idmateriau' => $cadre->idmateriau,
                        'idcouleur' => $couleurId,
                        'vel_idtaille' => $tailleId
                    ]);
                }
            }

            // 5. Handle Images
            if ($request->hasFile('images')) {
                foreach($request->file('images') as $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('img/velos'), $filename);
                    
                    $url = 'velos/' . $filename;
                    
                    $maxPos = Photo::where('idarticle', $velo->idarticle)->max('positionphoto') ?? 0;

                    Photo::create([
                        'idarticle' => $velo->idarticle,
                        'lienphoto' => $url,
                        'positionphoto' => $maxPos + 1
                    ]);
                }
            }
        });

        return redirect('/admin/velos')->with('status', 'Vélo modifié avec succès !');
    }

    public function delete($id)
    {
        $velo = Velo::find($id);

        if ($velo) {
            // Suppression manuelle en cascade
            
            // 1. Essayer de supprimer dans les tables enfants possibles
            \App\Models\VeloMusculaire::where('idarticle', $id)->delete();
            \App\Models\VeloElectrique::where('idarticle', $id)->delete();

            // Suppression des correspondances (Fix FK violation)
            $velo->correspondA()->delete();

            // 2. Supprimer les relations (pivot peutavoir)
            $velo->tailles()->detach();

            // 3. Supprimer les photos
            Photo::where('idarticle', $id)->delete();

            // 4. Supprimer Velo
            $velo->delete();
            
            // 5. Supprimer Article
            DB::table('article')->where('idarticle', $id)->delete();

            return redirect('/admin/velos')->with('status', 'Vélo supprimé avec succès !');
        }
        
        return redirect('/admin/velos')->with('error', 'Vélo introuvable.');
    }

    public function reorderPhotos(Request $request)
    {
        $order = $request->input('order');
        if(is_array($order)) {
            foreach($order as $index => $id) {
                Photo::where('idphoto', $id)->update(['positionphoto' => $index + 1]);
            }
        }
        return response()->json(['success' => true]);
    }

    public function deletePhoto($id)
    {
        $photo = Photo::find($id);
        if($photo) {
            // Optionnel : Supprimer le fichier physique si nécessaire
            // Storage::disk('public')->delete(str_replace('storage/', '', $photo->lienphoto));
            $photo->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 404);
    }
}