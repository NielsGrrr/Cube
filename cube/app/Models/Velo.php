<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Motcle;

class Velo extends Model
{
    use HasFactory;

    protected $table = "velo";
    protected $primaryKey = "idarticle";
    public $timestamps = false;

    protected $fillable = [
        'idarticle',
        'idmateriau',
        'idcouleur',
        'idtaille',
        'idmodele',
        'idmillesime',
        'idcategorie',
        'qtestock',
        'pourcentpromotion',
        'reference',
        'nomarticle',
        'prix',
        'poids',
        'description',
        'disponibiliteenligne',
    ];

    public function taille() {
        return $this->belongsTo(
            Taille::class,
            'idtaille'
        );
    }


    public function usage() 
    {
        return $this->belongsTo(
            Usage::class, 
            'idusage', 
            'idusage'  
        );
    }


    public function motcles()
    {
        return $this->belongsToMany(
            Motcle::class,      
            'faitreferencea',   
            'idarticle',        
            'idmotcle'         
        );
    }

    public function tailles() {
        return $this->belongsToMany(
            Taille::class,          // 1. Avec qui on se lie ?
            'peutavoir',            // 2. Quel est le nom de la table pivot ?
            'idarticle',            // 3. Quel est MON id dans la table pivot ?
            'idtaille'              // 4. Quel est L'AUTRE id dans la table pivot ?
        );
    }

    public function millesime() {
        return $this->belongsTo(
            Millesime::class,
            'idmillesime'           //Clé étrangère
        );
    }

    public function article()
    {
        return $this->hasOne(Article::class, 'reference', 'reference');
    }

    public function couleur() {
        return $this->belongsTo(
            Couleur::class,
            'idcouleur'
        );
    }

    public function couleurs() {
        return $this->belongsToMany (
            Couleur::class,
            'peutavoir',
            'idarticle',
            'idcouleur'
        )->distinct();
    }

    public function cadre() {
        return $this->belongsTo (
            Cadre::class,
            'idmateriau'
        );
    }

    public function cadres() {
        return $this->belongsToMany (
            Cadre::class,
            'peutavoir',
            'idarticle',
            'idmateriau'
        );
    }
    
    public function magasins() {
        return $this->belongsToMany(
            Magasinpartenaire::class,
            'estdisponibledans',
            'idarticle',
            'idnommagasin'
        )
        ->withPivot('disponibilite');
    }

    public function batteries() {
        return $this->belongsToMany(
            Batterie::class,
            'peutavoir4',
            'idarticle',
            'idtaillebatterie'
        );
    }

    public function categorie() {
        return $this->belongsTo(
            Categorie::class,
            'idcategorie',
            'idcategorie'
        );
    }

    public function modele() {
        return $this->belongsTo(
            Modele::class,
            'idmodele'
        );
    }

    public function accessoires() {
        return $this->belongsToMany(
            Accessoire::class,
            'estenlienavec',
            'vel_idarticle',
            'idarticle'
        );
    }

    public function velosSimilaires() {
        return $this->belongsToMany(
            Velo::class,
            'estsimilairea',
            'idarticle',
            'art_idarticle'
        );
    }

    public function correspondA() {
        return $this->hasMany(
            CorrespondA::class,
            'idarticle',
            'idarticle'
        );
    }
}