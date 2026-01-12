<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caracteristique extends Model
{
    use HasFactory;

    protected $table = "caracteristique";
    protected $primaryKey = "idcaracteristique";
    public $timestamps = false;
    protected $fillable = ['nomcaracteristique', 'idtypecaracteristique'];

    public function estCaracterisePars(){
        return $this->hasMany(
            Estcaracterisepar::class,
            'idcaracteristique'
        );
    }
    public function typeCaracteristique(){
        return $this->belongsTo(
            Typecaracteristique::class,
            'idtypecaracteristique'
        );
    }
}
