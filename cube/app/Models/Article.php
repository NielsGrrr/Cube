<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;
    
    protected $table = "article";
    protected $primaryKey = "idarticle";
    public $timestamps = false;

    protected $fillable = [
        'nomarticle',
        'prix',
        'poids',
        'reference',
        'disponibiliteenligne',
        'idcategorie',
        'qtestock',
        'pourcentpromotion',
        'description',
    ];

    public function velo() {
        return $this->belongsTo(Velo::class, 'reference', 'reference');
    }

    public function motcles()
    {
        return $this->belongsToMany(
            MotCle::class,
            'faitreferencea',
            'idarticle',      
            'idmotcle'       
        );
    }

    public function accessoire() {
        return $this->belongsTo(Velo::class, 'reference', 'reference');
    }

    public function estCaracterisePar() {
        return $this->hasMany(
            Estcaracterisepar::class,
            'idarticle'
        );
    }

    public function photos() {
        return $this->hasMany(
            Photo::class,
            'idarticle'
        )->orderBy('positionphoto');
    }
}
