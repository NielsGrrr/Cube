<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estcaracterisepar extends Model
{
    use HasFactory;

    protected $table = "estcaracterisepar";
    protected $primaryKey = "idestcaracterisepar";
    public $timestamps = false;
    protected $fillable = ['idarticle', 'idcaracteristique', 'valeurcaracterisque'];

    public function article(){
        return $this->belongsTo (
            Article::class,
            'idarticle'
        );
    }
    public function caracteristique(){
        return $this->belongsTo(
            Caracteristique::class,
            'idcaracteristique'
        );
    }
}
