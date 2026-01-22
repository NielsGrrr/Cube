<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Cadre;
use App\Models\Caracteristique;
use App\Models\Couleur;
use App\Models\Estcaracterisepar;
use App\Models\Estdisponibledans;
use App\Models\Magasinpartenaire;
use App\Models\Millesime;
use App\Models\Modele;
use App\Models\Peutavoir;
use App\Models\Peutavoir3;
use App\Models\Taille;
use App\Models\Typecaracteristique;
use App\Models\Velo;
use Illuminate\Http\Request;

class VeloDetailController extends Controller
{
  public function view($id)
  {
    $infos = $this->getInfos($id);

    $variantes = Velo::where('idmodele', $infos->idmodele)
    ->select('idarticle', 'idmodele', 'idtaille', 'idcouleur', 'idmateriau', 'reference', 'prix', 'qtestock')
    ->get();

    //envoie les infos des différents fonctions dans la vue
    return view('velo-view', ['infos' => $infos, 'caracteristiques' => $this->getCaracteristiques($id), 'photos' => $this->getPhotos($id), 'allMagasins' => Magasinpartenaire::all(), 'variantes' =>$variantes]);
  }

  //récupère les caractéristiques d'un vélo (table estcaracterisepar) en passant par l'article,
  //avec les nom de caractéristiques associés et leur type, pour l'affichage dans la fiche technique
  private function getCaracteristiques($id){
    $velo = Velo::findOrFail($id);
    $caracteristiques = Velo::with([
      'article.estcaracterisepar.caracteristique.typecaracteristique'
    ])->where('reference', $velo->reference)->firstOrFail();
    return $caracteristiques;
  }

  //récupère les infos des tables reliées au vélo
  private function getInfos($id) {
    $infos = Velo::with([
      'taille',
      'tailles',
      'couleur',
      'couleurs',
      'millesime',
      'cadre',
      'cadres',
      'magasins',
      'batteries',
      'accessoires',
      'velosSimilaires',
      'velosSimilaires.article.photos',
      'velosSimilaires.millesime'
    ])->findOrFail($id);

    //dd($infos);
    //dd($infos->velosSimilaires);

    return $infos;
  }

  //récupère les photos d'un vélo en passant par l'article qui lui est associé
  private function getPhotos($id) {
    $photos = Velo::with('article.photos')
        ->findOrFail($id);
    
    return $photos;
  }
}
