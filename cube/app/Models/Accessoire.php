<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accessoire extends Model
{
    use HasFactory;

    protected $table = "accessoire";
    protected $primaryKey = "idarticle";
    public $timestamps = false;

    public function article()
    {
        return $this->hasOne(Article::class, 'reference', 'reference');
    }
}
