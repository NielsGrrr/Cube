<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\Article;
use App\Models\Taille;
use App\Models\Couleur;

class PanierController extends Controller
{
    public function addVelo(Request $request)
    {
        $idarticle = $request->input('idarticle');
        $idTailelle = $request->input('idTaille');
        $idCouleur = $request->input('idCouleur');
        $panier = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        $found = false;
        foreach ($panier as &$item) {
            if ($item['idarticle'] == $idarticle && $item['idTaille'] == $idTailelle && $item['idCouleur'] == $idCouleur) {
                $item['quantite'] += 1;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $panier[] = [
                'idarticle' => $idarticle,
                'idTaille' => $idTailelle,
                'idCouleur' => $idCouleur,
                'quantite' => 1
            ];
        }
        Cookie::queue('panier', json_encode($panier), 60*24*30);
        return response()->json(['message' => 'Article ajouté au panier']);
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

        foreach ($panierCookie as $item) {
            $article = Article::find($item['idarticle']);
            $taille = isset($item['idTaille']) ? Taille::find($item['idTaille']) : null;
            $couleur = isset($item['idCouleur']) ? Couleur::find($item['idCouleur']) : null;
            $quantite = $item['quantite'];
            $panier[] = [
                'article' => $article,
                'taille' => $taille,
                'couleur' => $couleur,
                'quantite' => $quantite
            ];
        };
        return view("panier-list", [
            'panier' => $panier
        ]);
    }

    public function addQuantite($idarticle){
        $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        foreach ($panierCookie as &$item) {
            if ($item['idarticle'] == $idarticle) {
                $item['quantite'] += 1;
                break;
            }
        }
        Cookie::queue('panier', json_encode($panierCookie), 60*24*30);
        return redirect()->back();
    }

    public function delQuantite($idarticle){
        $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        foreach ($panierCookie as &$item) {
            if ($item['idarticle'] == $idarticle and $item['quantite'] > 1) {
                $item['quantite'] -= 1;
                break;
            }
        }
        Cookie::queue('panier', json_encode($panierCookie), 60*24*30);
        return redirect()->back();
    }
}
