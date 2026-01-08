<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DateHisto extends Model
{
    use HasFactory;

    protected $table = "date";
    protected $primaryKey = "iddate";
    public $timestamps = false;

   
}
