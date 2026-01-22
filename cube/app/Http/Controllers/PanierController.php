<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\Article;
use App\Models\Taille;
use App\Models\Couleur;
use App\Models\Batterie;
use App\Models\CodePromo;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

class PanierController extends Controller
{
    //Ajouter un vélo au panier
    public function addVelo(Request $request)
    {
        $idarticle = $request->input('idarticle');
        $idTailelle = $request->input('idTaille');
        $idCouleur = $request->input('idCouleur');
        $idBatterie = $request->input('idBatterie');
        $panier = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        $found = false;
        //On vérifie qu'on a aucun item dans le panier ayant les même caractéristiques que l'élement à rajouter
        foreach ($panier as &$item) {
            //S'il est trouvé, on incrémente la quantité
            if ($item['idarticle'] == $idarticle && $item['idTaille'] == $idTailelle && $item['idCouleur'] == $idCouleur && $item['idBatterie'] == $idBatterie) {
                $article = Article::find($item['idarticle']);
                if ($item['quantite'] < $article->qtestock) {
                    $item['quantite'] += 1;
                }
                $found = true;
                break;
            }
        }
        //Si on ne l'a pas trouvé, on ajoute une nouvelle ligne 
        if (!$found) {
            $panier[] = [
                'idarticle' => $idarticle,
                'idTaille' => $idTailelle,
                'idCouleur' => $idCouleur,
                'idBatterie' => $idBatterie,
                'quantite' => 1
            ];
        }
        Cookie::queue('panier', json_encode($panier), 60*24*30);
        return redirect()->back()->with('produitAdd', 'Le vélo a été ajouté au panier');
    }


    //Ajouter un accessoire au panier 
    public function addAccessoire(Request $request)
    {
        $idarticle = $request->input('idarticle');
        $panier = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        $found = false;
        //On vérifie qu'on a aucun item dans le panier ayant les même caractéristiques que l'élement à rajouter
        foreach ($panier as &$item) {
            //S'il est trouvé, on incrémente la quantité
            if ($item['idarticle'] == $idarticle) {
                $item['quantite'] += 1;
                $found = true;
                break;
            }
        }
        //Si on ne l'a pas trouvé, on ajoute une nouvelle ligne 
        if (!$found) {
            $panier[] = [
                'idarticle' => $idarticle,
                'quantite' => 1
            ];
        }
        Cookie::queue('panier', json_encode($panier), 60*24*30);
        return response()->back()->with('produitAdd', 'Le vélo a été ajouté au panier');
    }

    //Afficher le panier
    public function index()
    {
        $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        #return response()->json($panierCookie);
        $panier = [];
        $prixTotal = 0;
        //Pour chaque ligne du panier enregistrée en cookie, on crée un article et ses caractéristiques (s'il en a)
        foreach ($panierCookie as $item) {
            $article = Article::find($item['idarticle']);
            $taille = isset($item['idTaille']) ? Taille::find($item['idTaille']) : null;
            $couleur = isset($item['idCouleur']) ? Couleur::find($item['idCouleur']) : null;
            $batterie = isset($item['idBatterie']) ? Batterie::find($item['idbatterie']) : null;
            $quantite = intval($item['quantite']);
            $prixUnitaire = floatval($article->prix);
            $prixTotal = $prixTotal + ($article['prix'] * $quantite);
            $panier[] = [
                'article' => $article,
                'taille' => $taille,
                'couleur' => $couleur,
                'batterie' => $batterie,
                'quantite' => $quantite
            ];
        };
        //On crée des frais de livraison de 6 euros si le panier est rempli mais qu'il a un nb item < 50 
        if ($prixTotal >= 50 || $prixTotal == 0){
            $fraisLivraison = 0;
        }else {
            $fraisLivraison = 6;
        }
        $cookie = json_decode(Cookie::get('codepromo', '[]'), true);
        $nomCode = $cookie['code'] ?? null;
        //On réupère la promo en cookie
        $promo = CodePromo::where('codepromo', $nomCode)->first();
        //On vérifie qu'il y a une promo et si elle est active sinon on la supprime du panier
        if ($promo && $promo['estactif'] == false){
            $promo = null;
            Cookie::queue(Cookie::forget('codepromo'));
        }
        //On calcule la remise à afficher
        $remise = ($prixTotal * ($promo['pourcentpromo'] ?? 0) / 100);
        return view("panier-list", [
            'panier' => $panier,
            'prixTotal' => $prixTotal,
            'fraisLivraison' => $fraisLivraison,
            'remise' => $remise
        ]);
    }

    
    //Incrémenter le nombre d'article d'une ligne de panier
    public function addQuantite($idarticle, $idCouleur, $idTaille){
        $article = Article::find($idarticle);
        $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        //Pour chaque ligne du panier récupéré, on vérifie si les caractéristiques de la ligne à incrementer correspondent
        foreach ($panierCookie as &$item) {
            $cookieIdCouleur = $item['idCouleur'] ?? 0;
            $cookieIdTaille = $item['idTaille'] ?? 0;
            //Si les caractéristiques correspondent et que la qte en stock est suffisante, on incrémente la valeur
            if ($item['idarticle'] == $idarticle and $cookieIdCouleur == $idCouleur and $cookieIdTaille == $idTaille and $item['quantite'] < $article->qtestock) {
                $item['quantite'] += 1;
                break;
            }
        }
        Cookie::queue('panier', json_encode($panierCookie), 60*24*30);
        return redirect()->back();
    }


    //Décrémenter le nombre d'artice d'une ligne de panier
    public function delQuantite($idarticle, $idCouleur, $idTaille){
        $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        //Pour chaque ligne du panier récupéré, on vérifie si les caractéristiques de la ligne à decrementer correspondent
        foreach ($panierCookie as &$item) {
            $cookieIdCouleur = $item['idCouleur'] ?? 0;
            $cookieIdTaille = $item['idTaille'] ?? 0;
            //Si les caractéristiques correspondent et que la qte reste > 0, on décrémente la valeur
            if ($item['idarticle'] == $idarticle and $cookieIdCouleur == $idCouleur and $cookieIdTaille == $idTaille and $item['quantite'] > 1) {
                $item['quantite'] -= 1;
                break;
            }
        }
        Cookie::queue('panier', json_encode($panierCookie), 60*24*30);
        return redirect()->back();
    }


    //Supprimer une ligne du panier
    public function delArticle($idarticle, $idCouleur, $idTaille){
        $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        //Pour chaque ligne du panier récupéré, on vérifie si les caractéristiques de la ligne à supprimer correspondent
        foreach ($panierCookie as $article => $item) {
            $cookieIdCouleur = $item['idCouleur'] ?? 0;
            $cookieIdTaille = $item['idTaille'] ?? 0;
            //Si les caractéristiques correspondent, on supprime la ligne
            if ($item['idarticle'] == $idarticle and $cookieIdCouleur == $idCouleur and $cookieIdTaille == $idTaille) {
                unset($panierCookie[$article]);
                break;
            }
        }
        $panierCookie = array_values($panierCookie);
        Cookie::queue('panier', json_encode($panierCookie), 60*24*30);
        return redirect()->back();
    }

    
    //Saisir un code promo
    public function codePromo(Request $request){
        $code = $request->input('codepromo');
        $nouveauCodePromo = CodePromo::where('codepromo', $code)->first();
        //On vérifie que le nouveau code promo est actif
        if ($nouveauCodePromo && $nouveauCodePromo->estactif) {
            $cookieActuel = json_decode(Cookie::get('codepromo'), true);
            $remiseActuelle = $cookieActuel['remise'] ?? 0;
            $nouvelleRemise = $nouveauCodePromo->pourcentpromo;
            //On vérifie qu'il n'existe pas une remise plus intéressante sinon 
            if ($nouvelleRemise > $remiseActuelle) {
                $data = [
                    'code' => $code,
                    'remise' => $nouvelleRemise
                ];
                Cookie::queue('codepromo', json_encode($data), 60*24*30);
                return redirect()->back()->with('validPromo', true);
            }
        }
        return redirect()->back()->with('errPromo', true);
    }

    public function choixAdresse(Request $request){
        return view("commande-choix-livraison");
    }

    public function livraisonDomicile(){
        $id = Auth::id();
        $client = Client::with('adresses')->findOrFail($id);
        return view("commande-adresse-list", ['client' => $client]);
    }

    public function livraisonDomicileChoix($idAdresse){
        $idClient = Auth::id();
        $client = Client::with('adresses')->findOrFail($idClient);
        session([
            'adresse_livraison' => $idAdresse,
            'idmodelivraison' => 1
        ]);
        return view("commande-adresse-facturation", ['client' => $client]);
    }

    public function livraisonDomicileChoixFacturation($idAdresse){
        $id = Auth::id();
        $client = Client::with('adresses')->findOrFail($id);
        session(['adresse_facturation' => $idAdresse]);
        return redirect()->route('paiement.index');
    }
}