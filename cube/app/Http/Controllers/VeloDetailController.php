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
    return view('velo-view', ['infos' => $this->getInfos($id), 'caracteristiques' => $this->getCaracteristiques($id), 'photos' => $this->getPhotos($id)]);
  }

  private function getCaracteristiques($id){
    $velo = Velo::findOrFail($id);
    $caracteristiques = Velo::with([
      'article.estcaracterisepar.caracteristique.typecaracteristique'
    ])->where('reference', $velo->reference)->firstOrFail();
    return $caracteristiques;
  }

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

  private function getPhotos($id) {
    $photos = Velo::with('article.photos')
        ->findOrFail($id);
    
    return $photos;
  }
}
