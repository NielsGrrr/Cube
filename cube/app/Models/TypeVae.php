<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeVae extends Model
{
    use HasFactory;

    protected $table = 'vae';
    protected $primaryKey = 'idtypevae';
    public $timestamps = false; // Assuming no timestamps based on schema

    protected $fillable = ['nomtypevae'];
}
