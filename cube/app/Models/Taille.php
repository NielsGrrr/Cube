<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Taille extends Model
{
    use HasFactory;

    protected $table = "taille";
    protected $primaryKey = "idtaille";
    public $timestamps = false;

    public function velos() {
        return $this->hasMany(
            Velo::class,
            'peutavoir',
            'idtaille',
            'idarticle'
        );
    }
}
