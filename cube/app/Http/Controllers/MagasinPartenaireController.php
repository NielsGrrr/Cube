<?php

namespace App\Http\Controllers;

use App\Models\Magasinpartenaire;
use Illuminate\Http\Request;

class MagasinPartenaireController extends Controller
{
    public function livraisonRevendeur(){
        $revendeurs = Magasinpartenaire::get();
        return view('commande-livraison-revendeur', [
            'revendeurs'=> $revendeurs 
        ]);
    }
}
