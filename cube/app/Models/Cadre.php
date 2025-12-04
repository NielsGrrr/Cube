<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cadre extends Model
{
    use HasFactory;

    protected $table = "cadre";
    protected $primaryKey = "idmateriau";
    public $timestamps = false;

    public function velos() {
        return $this->hasMany(
            Velo::class,
            'idarticle'
        );
    }
}
