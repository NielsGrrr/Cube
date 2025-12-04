<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Millesime extends Model
{
    use HasFactory;
    
    protected $table = "millesime";
    protected $primaryKey = "idmillesime";
    public $timestamps = false;

    public function velos() {
        return $this->hasMany (
            Velo::class,
            'idarticle'
        );
    }
}
