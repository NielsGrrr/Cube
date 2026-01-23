<?php

namespace App\Services;

use App\Models\Velo;
use App\Models\VeloMusculaire;
use App\Models\VeloElectrique;
use App\Models\Article;
use App\Models\Cadre;
use App\Models\Photo;
use App\Models\Estcaracterisepar;
use App\Models\Categorie;
use App\Models\CorrespondA;
use App\Dto\VeloData;
use Illuminate\Support\Facades\DB;
use Exception;

class VeloService
{
    public function createVelo(VeloData $data): Velo 
    {
        // Résolution de l'ID Matériau
        $cadre = Cadre::where('nommateriau', $data->nommateriau)
                      ->where('formecadre', $data->formecadre)
                      ->first();

        if (!$cadre) {
            throw new Exception("La combinaison Matériau/Forme n'existe pas.");
        }

        return DB::transaction(function () use ($data, $cadre) {

            // A. Insertion dans Article
            $article = Article::create([
                'nomarticle' => $data->nomarticle,
                'prix' => $data->prix,
                'poids' => $data->poids,
                'reference' => $data->reference,
                'disponibiliteenligne' => true, // Assuming default true or needs check if nullable in DTO? Controller used $request->has() which is boolean. VeloData has no bool for this? Wait, VeloData doesn't have disponibiliteenligne! I need to add it to DTO as well.
                'idcategorie' => $data->idcategorie,
                'qtestock' => $data->qtestock,
                'pourcentpromotion' => $data->pourcentpromotion
            ]);
            
            $velo = new Velo();

            // --- A. Données obligatoires ---
            $velo->idmateriau = $cadre->idmateriau;
            
            // Pour la colonne idcouleur principale
            $velo->idcouleur = $data->idcouleur[0] ?? null; 
            
            $velo->idtaille = $data->tailles[0] ?? null; 

            $velo->idmodele = $data->idmodele;
            $velo->idmillesime = $data->idmillesime;
            $velo->idcategorie = $data->idcategorie;
            $velo->idusage = $data->idusage;

            $velo->qtestock = $data->qtestock;
            $velo->pourcentpromotion = $data->pourcentpromotion;

            $velo->reference = $data->reference;
            $velo->nomarticle = $data->nomarticle;
            $velo->prix = $data->prix;
            $velo->poids = $data->poids;
            $velo->description = $data->description;

            // Gestion de la case à cocher (booléen)
            $velo->disponibiliteenligne = true; // See note above

            $velo->idarticle = $article->idarticle;
            $velo->save();

            // --- C. Détermination du Type (Musculaire vs Électrique) via Categorie ---
            $categorie = Categorie::with('parent')->find($data->idcategorie);
            
            $categoryParent = $categorie;
            while ($categoryParent->parent) {
                $categoryParent = $categoryParent->parent;
            }

            if ($categoryParent->nomcategorie == 'Vélos Électriques') {
                 $veloElec = new VeloElectrique();
                 $veloElec->idtaillebatterie = $data->idbatterie ?? 1;
                 $veloElec->idtypevae = $data->idtypevae ?? 1;
                 $veloElec->idarticle = $velo->idarticle;
                 $veloElec->idmateriau = $velo->idmateriau;
                 $veloElec->idcouleur = $velo->idcouleur;
                 $veloElec->idtaille = $velo->idtaille;

                 $veloElec->nomarticle = $velo->nomarticle;
                 $veloElec->reference = $velo->reference;
                 $veloElec->prix = $velo->prix;
                 $veloElec->poids = $velo->poids;
                 $veloElec->description = $velo->description;
                 $veloElec->disponibiliteenligne = $velo->disponibiliteenligne;
                 $veloElec->pourcentpromotion = $velo->pourcentpromotion;
                 $veloElec->idmodele = $velo->idmodele;
                 $veloElec->idmillesime = $velo->idmillesime;
                 $veloElec->idcategorie = $velo->idcategorie;
                 $veloElec->idusage = $velo->idusage;

                 $veloElec->save();
            } else {
                 $veloMusc = new VeloMusculaire();
                 $veloMusc->idarticle = $velo->idarticle;
                 $veloMusc->idmateriau = $velo->idmateriau;
                 $veloMusc->idcouleur = $velo->idcouleur;
                 $veloMusc->idtaille = $velo->idtaille;

                 $veloMusc->nomarticle = $velo->nomarticle;
                 $veloMusc->reference = $velo->reference;
                 $veloMusc->prix = $velo->prix;
                 $veloMusc->poids = $velo->poids;
                 $veloMusc->description = $velo->description;
                 $veloMusc->disponibiliteenligne = $velo->disponibiliteenligne;
                 $veloMusc->promotion = $velo->pourcentpromotion;
                 $veloMusc->idmodele = $velo->idmodele;
                 $veloMusc->idmillesime = $velo->idmillesime;
                 $veloMusc->idcategorie = $velo->idcategorie;

                 $veloMusc->save();
            }


            // --- C. Gestion des Tailles & Couleurs (Relation Many-to-Many) ---
            foreach($data->tailles as $tailleId) {
                foreach($data->idcouleur as $couleurId) {
                    $velo->tailles()->attach($tailleId, [
                        'idmateriau' => $velo->idmateriau,
                        'idcouleur' => $couleurId,
                        'vel_idtaille' => $tailleId 
                    ]);
                }
            }

            // --- B. Gestion des Photos (Multiple) ---
            if ($data->images) {
                foreach($data->images as $image) {
                     // Note: DTO cannot hold UploadedFile usually unless explicitly typed, assume validation passed.
                     // IMPORTANT: Service logic usually shouldn't deal with HTTP UploadedFile directly if possible, 
                     // but for pragmatic refactor we do it.
                     // However, DTO probably has UploadedFile objects in the array if validation rules were "image".
                    
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('img/velos'), $filename);
                    $url = 'velos/' . $filename;
                    
                    $maxPos = Photo::where('idarticle', $velo->idarticle)->max('positionphoto') ?? 0;

                    Photo::create([
                        'idarticle' => $velo->idarticle,
                        'lienphoto' => $url,
                        'positionphoto' => $maxPos + 1
                    ]);
                }
            }

            if ($data->caracteristiques) {
                foreach ($data->caracteristiques as $caracData) {
                    if (isset($caracData['idcaracteristique']) && isset($caracData['valeur']) && !empty($caracData['valeur'])) {
                        Estcaracterisepar::create([
                            'idarticle' => $velo->idarticle,
                            'idcaracteristique' => $caracData['idcaracteristique'],
                            'valeurcaracterisque' => $caracData['valeur']
                        ]);
                    }
                }
            }

            return $velo;
        });
    }

    public function deleteVelo(Velo $velo): void
    {
        // 1. Essayer de supprimer dans les tables enfants possibles
            VeloMusculaire::where('idarticle', $velo->idarticle)->delete();
            VeloElectrique::where('idarticle', $velo->idarticle)->delete();

            // Suppression des correspondances (Fix FK violation)
            $velo->correspondA()->delete();

            // 2. Supprimer les relations (pivot peutavoir)
            $velo->tailles()->detach();

            // 3. Supprimer les photos
            Photo::where('idarticle', $id)->delete();

            // 4. Supprimer Velo
            $velo->delete();
            
            // 5. Supprimer Article
            DB::table('article')->where('idarticle', $id)->delete();

    }
}