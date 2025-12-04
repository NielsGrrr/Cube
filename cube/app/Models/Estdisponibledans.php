<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estdisponibledans extends Model
{
    use HasFactory;

    protected $table = "estdisponibledans";
    protected $primaryKey = "idestdisponibledans";
    public $timestamps = false;
}
