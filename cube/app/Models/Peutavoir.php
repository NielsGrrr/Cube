<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peutavoir extends Model
{
    use HasFactory;

    protected $table = "peutavoir";
    protected $primaryKey = "idpeutavoir";
    public $timestamps = false;
}
