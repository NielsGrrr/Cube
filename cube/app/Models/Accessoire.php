<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accessoire extends Model
{
    use HasFactory;

    protected $table = "accessoire";
    protected $primaryKey = "idarticle";
    public $timestamps = false;
    protected $fillable = [
        'reference',
        'nomarticle',
        'prix',
        'description',
        'disponibiliteenligne',
        'promotion',
        'idcategorie',
    ];

    public function article()
    {
        return $this->hasOne(Article::class, 'reference', 'reference');
    }

    public function accessoiresSimilaires() {
        return $this->belongsToMany(
            Accessoire::class,
            'estsimilairea',
            'idarticle',
            'art_idarticle'
        );
    }
}
