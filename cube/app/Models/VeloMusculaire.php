<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VeloMusculaire extends Model
{
    use HasFactory;

    protected $table = "velomusculaire";
    protected $primaryKey = "idarticle"; // Assuming shared PK behavior or simplified for Eloquent
    public $timestamps = false;

    // Define relationships similar to Velo if needed, or rely on Velo inheritance if we set it up that way.
    // However, since it's a separate model class in Laravel, we re-define or use a Trait unless we actually extend Velo class *and* Velo class is compatible.
    // User wants VeloController to use VeloMusculaire.

    public function categorie() {
        return $this->belongsTo(Categorie::class, 'idcategorie', 'idcategorie');
    }
    
    public function millesime() {
        return $this->belongsTo(Millesime::class, 'idmillesime');
    }

    public function couleur() {
        return $this->belongsTo(Couleur::class, 'idcouleur');
    }

    public function article() {
        return $this->hasOne(Article::class, 'idarticle', 'idarticle'); // Mapping idarticle to idarticle
    }
    
    // ... Copying other necessary relations or using a Trait would be better, but for now strict copy to ensure it works.
     public function photos() {
        return $this->hasMany(Photo::class, 'idarticle', 'idarticle');
    }
}
