<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Typecaracteristique extends Model
{
    use HasFactory;

    protected $table = "typecaracteristique";
    protected $primaryKey = "idtypecaracteristique";
    public $timestamps = false;

    public function caracteristiques(){
        return $this->hasMany(
            Caracteristique::class,
            'idcaracteristique'
        );
    }
}
