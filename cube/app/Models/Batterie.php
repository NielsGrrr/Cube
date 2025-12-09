<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batterie extends Model
{
    use HasFactory;

    protected $table = "batterie";
    protected $primaryKey = "idtaillebatterie";
    public $timestap = false;
}
