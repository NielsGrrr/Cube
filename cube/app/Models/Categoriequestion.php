<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Question;

class Categoriequestion extends Model
{
    use HasFactory;

    protected $table = "categoriequestion";
    protected $primaryKey = "idcatquestion";
    public $timestamps = false;

    public function Questions(){
        return $this->hasMany(Question::Class, 'idcatquestion');
    }

}