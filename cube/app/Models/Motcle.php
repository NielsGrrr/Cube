<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotCle extends Model
{
    protected $table = 'motcle'; 
    
    protected $primaryKey = 'idmotcle'; 

    public $timestamps = false;

    protected $fillable = ['nommotcle'];

    public function velos()
    {
        return $this->belongsToMany(
            Velo::class, 
            'faitreferencea', 
            'idmotcle', 
            'idarticle'
        );
    }
}