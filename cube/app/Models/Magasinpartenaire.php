<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magasinpartenaire extends Model
{
    use HasFactory;

    protected $table = "magasinpartenaire";
    protected $primaryKey = "idnommagasin";
    public $timestamps = false;
}
