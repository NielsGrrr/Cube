<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usage extends Model
{
    use HasFactory;

    protected $table = "usage";
    protected $primaryKey = "idusage";
    public $timestamps = false;

    public function velos() {
        return $this->hasMany(
            Velo::class, 
            'idusage', 
            'idusage'  
        );
    }
}