<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Geometrie extends Model
{
    use HasFactory;

    protected $table = 'geometrie';
    protected $primaryKey = 'idgeometrie';
    public $timestamps = false;
    
    protected $fillable = ['nompiece', 'taillepiece'];
}
