<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $table = 'commande';
    protected $primaryKey = 'idcommande';
    public $timestamps = false;

    protected $fillable = [
        'idnommagasin', 
        'idmodelivraison', 
        'idadresse', 
        'adr_idadresse', 
        'idclient', 
        'fraisdeport',
        'etat'
    ];

    public function magasin()
    {
        return $this->belongsTo(Magasinpartenaire::class, 'idnommagasin');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'idclient');
    }
    public function adresselivraison()
    {
        return $this->belongsTo(Adresse::class, 'idadresse');
    }
  
    public function adressefacturation()
    {
        return $this->belongsTo(AdresseFacturation::class, 'adr_idadresse');
    }
    public function modedelivraison()
    {
        return $this->belongsTo(ModeLivraison::class, 'idmodelivraison');
    }
    public function articles()
    {
        return $this->belongsToMany(Article::class, 'lignepanier', 'idcommande', 'idarticle')
            ->withPivot('qtepanier');
    }

    public function histo()
    {
        return $this->hasMany(Est::class, 'idcommande', 'idcommande');
    }
}
