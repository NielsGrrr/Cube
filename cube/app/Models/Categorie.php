<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $table = "categorie";
    protected $primaryKey = "idcategorie";
    public $timestamps = false;

    public function enfant()
    {
        return $this->hasMany(Categorie::class, 'cat_idcategorie');
    }

    public function parent()
    {
        return $this->belongsTo(Categorie::class, 'cat_idcategorie');
    }

    public function velos() {
        return $this->hasMany(
            Velo::class,
            'idcategorie',
            'idcategorie'
        );
    }

    /**
     * Scope pour récupérer les catégories racines (Niveau 1).
     * Ces catégories peuvent être parents de catégories de Niveau 2.
     */
    public function scopeEnfants($query)
    {
        return $query->whereNull('cat_idcategorie')->orderBy('nomcategorie');
    }

    /**
     * Scope pour récupérer les catégories de Niveau 2 (Enfants de racines).
     * Ces catégories peuvent être parents de catégories de Niveau 3.
     */
    public function scopePetitsEnfants($query)
    {
        // On récupère d'abord les IDs des racines
        $idsRacines = self::enfants()->pluck('idcategorie');
        
        return $query->whereIn('cat_idcategorie', $idsRacines)
                     ->distinct('nomcategorie')
                     ->orderBy('nomcategorie');
    }
}
