<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VeloElectrique extends Model
{
    protected $table = "veloelectrique";
    protected $primaryKey = "idarticle";
    public $timestamps = false;

    use HasFactory;

    public function categorie() {
    return $this->belongsTo(
        Categorie::class,
        'idcategorie',
        'idcategorie'
    );
}
public function millesime() {
        return $this->belongsTo(
            Millesime::class,
            'idmillesime'           //Clé étrangère
        );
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
            'peutavoir3',
            'idarticle',
            'idcouleur'
        );
    }

    public function article()
    {
        return $this->hasOne(Article::class, 'reference', 'reference');
    }
    public function batterie()
    {
        return $this->belongsToMany(
            Batterie::class,
            'peutavoir2',
            'idarticle',
            'idbatterie'
        );
    }
}
