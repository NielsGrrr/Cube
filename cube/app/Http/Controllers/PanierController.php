<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\Article;
use App\Models\Taille;
use App\Models\Couleur;
use App\Models\Batterie;

class PanierController extends Controller
{
    public function addVelo(Request $request)
    {
        $idarticle = $request->input('idarticle');
        $idTailelle = $request->input('idTaille');
        $idCouleur = $request->input('idCouleur');
        $idBatterie = $request->input('idBatterie');
        $panier = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        $found = false;
        foreach ($panier as &$item) {
            if ($item['idarticle'] == $idarticle && $item['idTaille'] == $idTailelle && $item['idCouleur'] == $idCouleur && $item['idBatterie'] == $idBatterie) {
                $article = Article::find($item['idarticle']);
                if ($item['quantite'] < $article->qtestock) {
                    $item['quantite'] += 1;
                }
                $found = true;
                break;
            }
        }
        if (!$found) {
            $panier[] = [
                'idarticle' => $idarticle,
                'idTaille' => $idTailelle,
                'idCouleur' => $idCouleur,
                'idBatterie' => $idBatterie,
                'quantite' => 1
            ];
        }
        $qteTotPanier = 1;
        Cookie::queue('panier', json_encode($panier), 60*24*30);
        return redirect()->back();
    }


    public function addAccessoire(Request $request)
    {
        $idarticle = $request->input('idarticle');
        $panier = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        $found = false;
        foreach ($panier as &$item) {
            if ($item['idarticle'] == $idarticle) {
                $item['quantite'] += 1;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $panier[] = [
                'idarticle' => $idarticle,
                'quantite' => 1
            ];
        }
        Cookie::queue('panier', json_encode($panier), 60*24*30);
        return response()->json(['message' => 'Article ajouté au panier']);
    }

    public function index()
    {
        $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        #return response()->json($panierCookie);
        $panier = [];
        $qteTotale = 0;
        foreach ($panierCookie as $item) {
            $article = Article::find($item['idarticle']);
            $taille = isset($item['idTaille']) ? Taille::find($item['idTaille']) : null;
            $couleur = isset($item['idCouleur']) ? Couleur::find($item['idCouleur']) : null;
            $batterie = isset($item['idBatterie']) ? Batterie::find($item['idbatterie']) : null;
            $quantite = $item['quantite'];
            $panier[] = [
                'article' => $article,
                'taille' => $taille,
                'couleur' => $couleur,
                'batterie' => $batterie,
                'quantite' => $quantite
            ];
            $qteTotale = $qteTotale + $article['prix'] * $quantite;
        };
        if ($qteTotale >= 50){
            $fraisLivraison = 0;
        }else {
            $fraisLivraison = 6;
        }
        return view("panier-list", [
            'panier' => $panier,
            'qteTotale' => $qteTotale,
            'fraisLivraison' => $fraisLivraison
        ]);
    }

    public function addQuantite($idarticle, $idCouleur, $idTaille){
        $article = Article::find($idarticle);
        $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        foreach ($panierCookie as &$item) {
            $cookieIdCouleur = $item['idCouleur'] ?? 0;
            $cookieIdTaille = $item['idTaille'] ?? 0;
            if ($item['idarticle'] == $idarticle and $cookieIdCouleur == $idCouleur and $cookieIdTaille == $idTaille and $item['quantite'] < $article->qtestock) {
                $item['quantite'] += 1;
                break;
            }
        }
        Cookie::queue('panier', json_encode($panierCookie), 60*24*30);
        return redirect()->back();
    }

    public function delQuantite($idarticle, $idCouleur, $idTaille){
        $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        foreach ($panierCookie as &$item) {
            $cookieIdCouleur = $item['idCouleur'] ?? 0;
            $cookieIdTaille = $item['idTaille'] ?? 0;
            if ($item['idarticle'] == $idarticle and $cookieIdCouleur == $idCouleur and $cookieIdTaille == $idTaille and $item['quantite'] > 1) {
                $item['quantite'] -= 1;
                break;
            }
        }
        Cookie::queue('panier', json_encode($panierCookie), 60*24*30);
        return redirect()->back();
    }
}
