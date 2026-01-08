<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Categoriequestion;

class Question extends Model
{
    use HasFactory;

    protected $table = "question";
    protected $primaryKey = "idquestion";
    public $timestamps = false;

    public function Categoriequestion(){
        return $this->belongsTo(Categoriequestion::Class, 'idcatquestion');
    }

}