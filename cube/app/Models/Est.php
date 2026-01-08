<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Est extends Model
{
    protected $table = 'est';
    protected $primaryKey = 'idest';
    public $timestamps = false;

    protected $fillable = [
        'idcommande',
        'iddate',
        'nometat',
        'codeetat'
    ];

    public function commande()
    {
        return $this->belongsTo(Commande::class, 'idcommande', 'idcommande');
    }

    public function date()
    {
        return $this->belongsTo(Date::class, 'iddate', 'iddate');
    }
}
