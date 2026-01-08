<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LignePanier extends Model
{
    use HasFactory;

    protected $table = 'lignepanier';
    protected $primaryKey = 'idpanier';
    public $timestamps = false;

    protected $fillable = [
        'idarticle',
        'idclient',
        'idcommande',
        'qtepanier'
    ];
}
