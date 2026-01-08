<?php

namespace App\Http\Controllers;

use App\Models\Accessoire;
use Illuminate\Http\Request;

class AccessoireDetailController extends Controller
{
    //Retourne la vue avec les infos nécessaires
    public function view($id) {
        return view('accessoire-view', ['infos' => $this->getInfos($id), 'photos' => $this->getPhotos($id), 'caracteristiques' => $this->getCaracteristiques($id)]);
    }

    //Récupère les accessoires qui sont similaires à d'autres
    private function getInfos($id) {
        $accessoire = Accessoire::with([
          'accessoiresSimilaires',
          'accessoiresSimilaires.article.photos'    
        ])->FindOrFail($id);

        return $accessoire;
    }

    //Récupères les infos d'un accessoire
    private function getCaracteristiques($id){
        $accessoire = Accessoire::findOrFail($id);
        $caracteristiques = Accessoire::with([
          'article.estcaracterisepar.caracteristique.typecaracteristique'
        ])->where('reference', $accessoire->reference)->firstOrFail();
        return $caracteristiques;
    }

    //Récupère les photos d'un accessoire en passant par l'article qui lui est associé
    private function getPhotos($id) {
    $photos = Accessoire::with('article.photos')
        ->findOrFail($id);
    
    return $photos;
  }
}
