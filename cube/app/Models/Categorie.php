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
}
