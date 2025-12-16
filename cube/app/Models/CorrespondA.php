<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondA extends Model
{
    use HasFactory;

    protected $table = 'corresponda';
    protected $primaryKey = 'idcorresponda';
    public $timestamp = false;

    public function taille() {
        return $this->belongsTo(
            Taille::class,
            'idtaille',
            'idtaille'
        );
    }

    public function geometrie()
    {
        return $this->belongsTo(
            Geometrie::class,
            'idgeometrie',
            'idgeometrie'
        );
    }
}
