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
        'fraisdeport'
    ];

    public function magasin()
    {
        return $this->belongsTo(Magasinpartenaire::class, 'idnommagasin');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'idclient');
    }

  
    public function adressefacturation()
    {
        return $this->belongsTo(AdresseFacturation::class, 'adr_idadresse');
    }
    public function modeLivraison()
    {
        return $this->belongsTo(ModeLivraison::class, 'idmodeLivraison');
    }
    public function articles()
    {
        return $this->belongsToMany(Article::class, 'lignepanier', 'idcommande', 'idarticle')
            ->withPivot('qtepanier');
    }

    public function histo()
    {
        return $this->belongsToMany(DateHisto::class, 'Est', 'idcommande', 'iddate');
    }
}
