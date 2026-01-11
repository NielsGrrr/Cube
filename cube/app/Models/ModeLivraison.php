<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModeLivraison extends Model
{
    use HasFactory;

    protected $table = 'modedelivraison';
    protected $primaryKey = 'idmodelivraison';
    public $timestamps = false;
}
