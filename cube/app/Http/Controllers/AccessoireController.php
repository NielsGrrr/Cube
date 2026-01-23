<?php
namespace App\Http\Controllers;
use App\Models\Accessoire;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AccessoireController extends Controller
{
    public function index(Request $request)
    {
        
        $accessoire = Accessoire::query();
     
        
        // Prix Min et Max global de la BDD
        $minPrix = Accessoire::min('prix');
        $maxPrix = Accessoire::max('prix');
        $disponibiliteenligne = Accessoire::select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')
            ->get();
        $matiere = Accessoire::select('accessoire.idmatiere','matiere.nommatiere', DB::raw('COUNT(*) as nombre_matiere'))
            ->join('matiere', 'matiere.idmatiere', '=', 'accessoire.idmatiere')
            ->groupBy('matiere.nommatiere', 'accessoire.idmatiere')
            ->get();
        $taille = Accessoire::select('accessoire.idtaille','taille.libelletaille', DB::raw('COUNT(*) as nombre_taille'))
            ->join('taille', 'taille.idtaille', '=', 'accessoire.idtaille')
            ->groupBy('taille.libelletaille', 'accessoire.idtaille')
            ->get();
   
        // Filtre Prix de l'input user
        $prixMin = $request->get('prix_min');
        $prixMax = $request->get('prix_max');
        if ($prixMin) {
            $accessoire->where('prix', '>=', $prixMin);
        }
        if ($prixMax) {
            $accessoire->where('prix', '<=', $prixMax);
        }
        $dispoRecup = $request->input('dispo', []);
        if (!empty($dispoRecup)) {
            $accessoire->whereIn('disponibiliteenligne', $dispoRecup);
        }
        $matieresSelectionnees = $request->input('matiere');
        if (!empty($matieresSelectionnees)) {
            $accessoire->whereIn('idmatiere', $matieresSelectionnees);
        }
        $tailleSelectionnees = $request->input('taille');
        if (!empty($tailleSelectionnees)) {
            $accessoire->whereIn('idtaille', $tailleSelectionnees);
        }
       //------------Tri-------------------/
        $sort = $request->get('tri', 'default'); 
        switch ($sort) {
            case 'nom_asc':
                $accessoire->orderBy('nomarticle', 'asc'); 
                break;
            case 'nom_desc':
                $accessoire->orderBy('nomarticle', 'desc');
                break;
            case 'prix_asc':
                $accessoire->orderBy('prix', 'asc');
                break;
            case 'prix_desc':
                $accessoire->orderBy('prix', 'desc');
                break;
            case 'ref_asc':
                $accessoire->orderBy('reference', 'asc');
                break;
            case 'ref_desc':
                $accessoire->orderBy('reference', 'desc');
                break;
            default:
                $accessoire->orderBy('idarticle', 'desc'); 
                break;
        }
       // On récupère et envoie les données
        $accessoires = $accessoire->with('article.photos')->get();
        return view("accessoire-list", [
            'accessoires' => $accessoires, 
            'disponibilite' => $disponibiliteenligne,
            'minPrix' => $minPrix,
            'maxPrix' => $maxPrix,
            'matiere' => $matiere, 
            'taille' => $taille,
        ]);
    }
    public function showByCategory($id, Request $request)
    {
       
        $sousCategories = Categorie::where('cat_idcategorie', $id)->pluck('idcategorie')->toArray();
        $categoriesIds = array_merge([$id], $sousCategories);
        $accessoire = Accessoire::query();
        $accessoire->whereIn('idcategorie', $categoriesIds);
      
        
        // Prix Min et Max Global BDD
        $minPrix = Accessoire::min('prix'); 
        $maxPrix = Accessoire::max('prix');
        $disponibiliteenligne = Accessoire::whereIn('idcategorie', $categoriesIds)
            ->select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')
            ->get();
        $matiere = Accessoire::whereIn('idcategorie', $categoriesIds)
            ->select('accessoire.idmatiere','matiere.nommatiere', DB::raw('COUNT(*) as nombre_matiere'))
            ->join('matiere', 'matiere.idmatiere', '=', 'accessoire.idmatiere')
            ->groupBy('matiere.nommatiere', 'accessoire.idmatiere')
            ->get();
        $taille = Accessoire::whereIn('idcategorie', $categoriesIds)
            ->select('accessoire.idtaille','taille.libelletaille', DB::raw('COUNT(*) as nombre_taille'))
            ->join('taille', 'taille.idtaille', '=', 'accessoire.idtaille')
            ->groupBy('taille.libelletaille', 'accessoire.idtaille')
            ->get();
        
        // Filtre Prix de l'input utilisateur
        $prixMin = $request->get('prix_min');
        $prixMax = $request->get('prix_max');
        if ($prixMin) {
            $accessoire->where('prix', '>=', $prixMin);
        }
        if ($prixMax) {
            $accessoire->where('prix', '<=', $prixMax);
        }
        $dispoRecup = $request->input('dispo', []);
        if (!empty($dispoRecup)) {
            $accessoire->whereIn('disponibiliteenligne', $dispoRecup);
        }
        $matieresSelectionnees = $request->input('matiere');
        if (!empty($matieresSelectionnees)) {
            $accessoire->whereIn('idmatiere', $matieresSelectionnees);
        }
        $tailleSelectionnees = $request->input('taille');
        if (!empty($tailleSelectionnees)) {
            $accessoire->whereIn('idtaille', $tailleSelectionnees);
        }
        //-----------------Tri-----------------------/
        $sort = $request->get('tri', 'default');
        switch ($sort) {
            case 'nom_asc':
                $accessoire->orderBy('nomArticle', 'asc');
                break;
            case 'nom_desc':
                $accessoire->orderBy('nomArticle', 'desc');
                break;
            case 'prix_asc':
                $accessoire->orderBy('prix', 'asc');
                break;
            case 'prix_desc':
                $accessoire->orderBy('prix', 'desc');
                break;
            case 'ref_asc':
                $accessoire->orderBy('reference', 'asc');
                break;
            case 'ref_desc':
                $accessoire->orderBy('reference', 'desc');
                break;
            default:
                $accessoire->orderBy('idarticle', 'desc');
                break;
        }
      //----------------On récupère et on envoie les données-------------------/
        $accessoires = $accessoire->with('article.photos')->get();
        return view("accessoire-list", [
            'accessoires' => $accessoires,
            'disponibilite' => $disponibiliteenligne,
            'minPrix' => $minPrix,
            'maxPrix' => $maxPrix,
            'taille' => $taille,
            'matiere' => $matiere,
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'nomarticle' => 'required|string|max:255',
            'reference' => 'required|string|max:50',
            'prix' => 'required|numeric|min:0',
            'poids' => 'required|numeric|min:0',
            'qtestock' => 'required|integer|min:0',
            'idcategorie' => 'required|exists:categorie,idcategorie',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);
        DB::transaction(function() use ($request) {
            // 1. Création de l'Article
            $article = new \App\Models\Article();
            $article->nomarticle = $request->nomarticle;
            $article->reference = $request->reference;
            $article->prix = $request->prix;
            $article->poids = $request->poids;
            $article->qtestock = $request->qtestock;
            $article->idcategorie = $request->idcategorie;
            $article->description = $request->description;
            $article->disponibiliteenligne = $request->has('disponibiliteenligne');
            $article->pourcentpromotion = $request->promotion;
            $article->save();
            // 2. Création de l'Accessoire (Duplication des données, contrainte du schéma)
            $accessoire = new Accessoire();
            $accessoire->idarticle = $article->idarticle;
            $accessoire->nomarticle = $request->nomarticle;
            $accessoire->reference = $request->reference;
            $accessoire->prix = $request->prix;
            $accessoire->poids = $request->poids;
            $accessoire->idcategorie = $request->idcategorie;
            $accessoire->description = $request->description;
            $accessoire->disponibiliteenligne = $request->has('disponibiliteenligne');
            $accessoire->pourcentpromotion = $request->promotion;
            $accessoire->save();
            // 3. Gestion des images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('photos_articles', 'public');
                    $photo = new \App\Models\Photo();
                    $photo->idarticle = $article->idarticle;
                    $photo->lienphoto = $path;
                    $photo->save();
                }
            }
        });
        return redirect('/admin/accessoires')->with('status', 'Accessoire ajouté avec succès !');
    }
    // Fonction pour tester /
    public function disponibilite()
    {
        $disponibiliteenligne = Accessoire::select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')
            ->get();
        return view("accessoire-dispo", ['disponibilite' => $disponibiliteenligne]);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nomarticle' => 'required|string|max:255',
            'reference' => 'required|string|max:50',
            'prix' => 'required|numeric|min:0',
            'qtestock' => 'required|integer|min:0',
            'idcategorie' => 'required|exists:categorie,idcategorie'
        ]);
        $accessoire = Accessoire::findOrFail($id);
        $article = $accessoire->article;
        DB::transaction(function() use ($request, $accessoire, $article) {
            if($article) {
                $article->update([
                    'nomarticle' => $request->input('nomarticle'),
                    'reference' => $request->input('reference'),
                    'prix' => $request->input('prix'),
                    'qtestock' => $request->input('qtestock'),
                    'idcategorie' => $request->input('idcategorie'),
                    'description' => $request->input('description')
                ]);
            }
            $accessoire->update([
                'reference' => $request->input('reference'),
                'idcategorie' => $request->input('idcategorie')
            ]);
        });
        return redirect('/admin/accessoires')->with('status', 'Accessoire modifié avec succès !');
    }
}