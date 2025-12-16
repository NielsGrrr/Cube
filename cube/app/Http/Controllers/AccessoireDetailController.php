<?php

namespace App\Http\Controllers;

use App\Models\Accessoire;
use Illuminate\Http\Request;

class AccessoireDetailController extends Controller
{
    public function view($id) {
        return view('accessoire-view', ['infos' => $this->getInfos($id), 'photos' => $this->getPhotos($id), 'caracteristiques' => $this->getCaracteristiques($id)]);
    }

    private function getInfos($id) {
        $accessoire = Accessoire::with([
          'accessoiresSimilaires',
          'accessoiresSimilaires.article.photos'    
        ])->FindOrFail($id);

        return $accessoire;
    }

    private function getCaracteristiques($id){
        $accessoire = Accessoire::findOrFail($id);
        $caracteristiques = Accessoire::with([
          'article.estcaracterisepar.caracteristique.typecaracteristique'
        ])->where('reference', $accessoire->reference)->firstOrFail();
        return $caracteristiques;
      }

    private function getPhotos($id) {
    $photos = Accessoire::with('article.photos')
        ->findOrFail($id);
    
    return $photos;
  }
}
