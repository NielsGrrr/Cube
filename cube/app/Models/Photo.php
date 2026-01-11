<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;

    protected $table = "photo";
    protected $primaryKey = "idphoto";
    public $timestamps = false;
    protected $fillable = [
        'idphoto',
        'idarticle',
        'lienphoto',
        'positionphoto',
    ];

    public function article() {
        return $this->belongsTo(
            Article::class,
            'idarticle'           //Clé étrangère
        );
    }
}
