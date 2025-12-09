<?php

namespace App\Http\Controllers;

use App\Models\Accessoire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccessoireController extends Controller
{
    public function index(Request $request)
    {
        $query = Accessoire::query();

        $minPrix = Accessoire::min('prix');
        $maxPrix = Accessoire::max('prix');

        $prixMin = $request->get('prix_min');
        $prixMax = $request->get('prix_max');

        if ($prixMin) {
            $query->where('prix', '>=', $prixMin);
        }

        if ($prixMax) {
            $query->where('prix', '<=', $prixMax);
        }

        $dispoRecup = $request->input('dispo', []);

        if (!empty($dispoRecup)) {
            $query->whereIn('disponibiliteenligne', $dispoRecup);
        }


        $matieresSelectionnees = $request->input('matiere');

        if (!empty($matieresSelectionnees)) {
            $query->whereIn('idmatiere', $matieresSelectionnees);
        }

        $tailleSelectionnees = $request->input('taille');

        if (!empty($tailleSelectionnees)) {
            $query->whereIn('idtaille', $tailleSelectionnees);
        }



        $sort = $request->get('tri', 'default'); 

        switch ($sort) {
            case 'nom_asc':
                $query->orderBy('nomarticle', 'asc'); 
                break;
            case 'nom_desc':
                $query->orderBy('nomarticle', 'desc');
                break;
            case 'prix_asc':
                $query->orderBy('prix', 'asc');
                break;
            case 'prix_desc':
                $query->orderBy('prix', 'desc');
                break;
            case 'ref_asc':
                $query->orderBy('reference', 'asc');
                break;
            case 'ref_desc':
                $query->orderBy('reference', 'desc');
                break;
            default:
                $query->orderBy('idarticle', 'desc'); 
                break;
        }


    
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
        


        $accessoires = $query->get();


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
        $idsArray = explode(',', $id);

        $query = Accessoire::query();
        $query->whereIn('idcategorie', $idsArray);

        $minPrix = Accessoire::min('prix');
        $maxPrix = Accessoire::max('prix');

        $prixMin = $request->get('prix_min');
        $prixMax = $request->get('prix_max');

        if ($prixMin) {
            $query->where('prix', '>=', $prixMin);
        }

        if ($prixMax) {
            $query->where('prix', '<=', $prixMax);
        }

        $dispoRecup = $request->input('dispo', []);

        if (!empty($dispoRecup)) {
            $query->whereIn('disponibiliteenligne', $dispoRecup);
        }
        $matieresSelectionnees = $request->input('matiere');

        if (!empty($matieresSelectionnees)) {
            $query->whereIn('idmatiere', $matieresSelectionnees);
        }

        $tailleSelectionnees = $request->input('taille');

        if (!empty($tailleSelectionnees)) {
            $query->whereIn('idtaille', $tailleSelectionnees);
        }


        $sort = $request->get('tri', 'default');

        switch ($sort) {
            case 'nom_asc':
                $query->orderBy('nomArticle', 'asc');
                break;
            case 'nom_desc':
                $query->orderBy('nomArticle', 'desc');
                break;
            case 'prix_asc':
                $query->orderBy('prix', 'asc');
                break;
            case 'prix_desc':
                $query->orderBy('prix', 'desc');
                break;
            case 'ref_asc':
                $query->orderBy('reference', 'asc');
                break;
            case 'ref_desc':
                $query->orderBy('reference', 'desc');
                break;
            default:
                $query->orderBy('idarticle', 'desc');
                break;
        }

        $accessoires = $query->get();

        $disponibiliteenligne = Accessoire::whereIn('idcategorie', $idsArray)
            ->select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')
            ->get();


        $matiere = Accessoire::whereIn('idcategorie', $idsArray)
        ->select('accessoire.idmatiere','matiere.nommatiere', DB::raw('COUNT(*) as nombre_matiere'))
        ->join('matiere', 'matiere.idmatiere', '=', 'accessoire.idmatiere')
        ->groupBy('matiere.nommatiere', 'accessoire.idmatiere')
        ->get();

        $taille = Accessoire::whereIn('idcategorie', $idsArray)
        ->select('accessoire.idtaille','taille.libelletaille', DB::raw('COUNT(*) as nombre_taille'))
        ->join('taille', 'taille.idtaille', '=', 'accessoire.idtaille')
        ->groupBy('taille.libelletaille', 'accessoire.idtaille')
        ->get();


        return view("accessoire-list", [
            'accessoires' => $accessoires,
            'disponibilite' => $disponibiliteenligne,
            'minPrix' => $minPrix,
            'maxPrix' => $maxPrix,
            'taille' => $taille,
            'matiere' => $matiere,

        ]);
    }

    public function disponibilite()
    {
        $disponibiliteenligne = Accessoire::select('disponibiliteenligne', DB::raw('COUNT(*) as nombre_disponibiliteenligne'))
            ->groupBy('disponibiliteenligne')
            ->get();

        return view("accessoire-dispo", ['disponibilite' => $disponibiliteenligne]);
    }
}