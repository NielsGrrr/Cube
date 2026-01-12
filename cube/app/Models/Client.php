<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Client extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = "client";
    protected $primaryKey = "idclient";
    public $timestamps = false;

    protected $fillable = [
        'idcivilite',      // SQL: idcivilite
        'nomclient',       // SQL: nomclient
        'prenomclient',    // SQL: prenomclient
        'email',           // SQL: email
        'motdepasse',      // SQL: motdepasse
        'datenaissance',   // SQL: datenaissance
        'newsletter',      // SQL: newsletter
        'datederniereactivite', // SQL: datederniereactivite
    ];

    public function getAuthPassword()
    {
        return $this->motdepasse; 
    }

    public function anonymize() {
        $this->update([
            'nomclient' => 'Anonyme',
            'prenomclient' => 'Anonyme',
            'email' => 'anonyme_' . $this->idclient . '@deleted.com',
            'motdepasse' => bcrypt(Str::random(40)),
            'datenaissance' => null,
            'newsletter' => 0
        ]);

        $this->adresses()->detach();
    }

    public function adresses()
    {
        return $this->belongsToMany(Adresse::class, 'enregistre', 'idclient', 'idadresse');
    }

    public function civilite()
    {
        return $this->belongsTo(Civilite::class, 'idcivilite');
    }
    public function commandes()
    {
        return $this->hasMany(Commande::class, 'idclient', 'idclient');
    }
}
