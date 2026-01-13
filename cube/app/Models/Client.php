<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Twilio\Rest\Client as TwilioClient;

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
        'two_factor_code',
        'two_factor_expires_at',
        'mobile',
        'is_2fa_enabled',
    ];

    protected $casts = [
        'is_2fa_enabled' => 'boolean',
    ];

    // Méthode pour générer le code
public function generateTwoFactorCode()
{
    $this->timestamps = false; // Pour ne pas toucher au updated_at
    $this->two_factor_code = rand(100000, 999999);
    $this->two_factor_expires_at = now()->addMinutes(10);
    $this->save();
}

// Méthode pour envoyer le SMS
public function sendTwoFactorCode()
{
    // Si tu n'as pas encore configuré Twilio, décommente la ligne ci-dessous pour voir le code dans les logs
    \Log::info("CODE 2FA pour {$this->idclient} : {$this->two_factor_code}"); 

    try {
        if (empty($this->mobile)) {
             \Log::warning("Tentative d'envoi 2FA sans mobile pour Client ID: {$this->idclient}");
             return; // On arrête là pour éviter le crash
        }
        // Formatage du numéro (06/07 -> +336/7)
        $mobileToSend = $this->mobile;
        if (substr($mobileToSend, 0, 1) === '0') {
            $mobileToSend = '+33' . substr($mobileToSend, 1);
        }

        $twilio = new TwilioClient(env('TWILIO_SID'), env('TWILIO_TOKEN'));
        $twilio->messages->create(
            $mobileToSend,
            [
                'from' => env('TWILIO_FROM'),
                'body' => "Votre code de connexion CUBE est : " . $this->two_factor_code
            ]
        );
    } catch (\Exception $e) {
        // En cas d'erreur (ex: numéro invalide), on log mais on ne plante pas tout
        \Log::error("Erreur Twilio: " . $e->getMessage());
    }
}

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
