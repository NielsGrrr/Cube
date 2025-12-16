<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModeLivraison extends Model
{
    use HasFactory;

    protected $table = 'modeLivraison';
    protected $primaryKey = 'idmodeLivraison';
    public $timestamps = false;
}
