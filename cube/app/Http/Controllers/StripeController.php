<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Illuminate\Support\Facades\Cookie;
use App\Models\Article;
use App\Models\Taille;
use App\Models\Couleur;
use App\Models\Batterie;
use App\Models\CodePromo;
use App\Models\Commande;
use App\Models\LignePanier;

class StripeController extends Controller
{
    //Afficher le paiement
    public function index()
    {
        $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        #return response()->json($panierCookie);
        $panier = [];
        $prixTotal = 0;
        //Pour chaque ligne du panier enregistrée en cookie, on crée un article et ses caractéristiques (s'il en a)
        foreach ($panierCookie as $item) {
            $article = Article::find($item['idarticle']);
            $taille = isset($item['idTaille']) ? Taille::find($item['idTaille']) : null;
            $couleur = isset($item['idCouleur']) ? Couleur::find($item['idCouleur']) : null;
            $batterie = isset($item['idBatterie']) ? Batterie::find($item['idbatterie']) : null;
            $quantite = $item['quantite'];
            $panier[] = [
                'article' => $article,
                'taille' => $taille,
                'couleur' => $couleur,
                'batterie' => $batterie,
                'quantite' => $quantite
            ];
            //On ajoute le prix de cette ligne au prix total 
            $prixTotal = $prixTotal + $article['prix'] * $quantite;
        };
        //On crée des frais de livraison de 6 euros si le panier est rempli mais qu'il a un nb item < 50 
        if ($prixTotal >= 50 || $prixTotal==0){
            $fraisLivraison = 0;
        }else {
            $fraisLivraison = 6;
        }
        //On réupère la promo en cookie
        $cookie = json_decode(Cookie::get('codepromo', '[]'), true);
        $nomCode = $cookie['code'] ?? null;
        $promo = CodePromo::where('codepromo', $nomCode)->first();
        //On vérifie qu'il y a une promo et si elle est active sinon on la supprime du panier
        if ($promo && $promo['estactif'] == false){
            $promo = null;
            Cookie::queue(Cookie::forget('codepromo'));
        }
        //On calcule la remise à afficher
        $remise = ($prixTotal * ($promo['pourcentpromo'] ?? 0) / 100);
        $totalFinal = ($prixTotal - $remise) + $fraisLivraison;
        //Multiplie total par 100 car Stripe attend centimes
        $montantADebiter = round($totalFinal * 100); 
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $intent = PaymentIntent::create([
            'amount' => $montantADebiter,
            'currency' => 'eur',
            //Active toutes les méthodes de paiement activées depuis le compte Stripe
            'automatic_payment_methods' => ['enabled' => true]
        ]);

        return view('paiement', [
            'clientSecret' => $intent->client_secret,
            'panier' => $panier,
            'prixTotal' => $prixTotal,
            'fraisLivraison' => $fraisLivraison,
            'remise' => $remise,
            'totalFinal' => $totalFinal
        ]);
    }

    //Afficher la page de succès ou d'erreur après le paiement
    public function success(Request $request)
    {
        $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
        $prixTotal = 0;
        foreach ($panierCookie as $item) {
            $article = Article::find($item['idarticle']);
            $quantite = $item['quantite'];
            $prixTotal = $prixTotal + $article['prix'] * $quantite;
        };
        $fraisLivraison = 0;
        if ($prixTotal > 0 && $prixTotal < 50)
            $fraisLivraison = 6;

        //Si l'URL renvoie une erreur, on revient en arrière
        if ($request->input('redirect_status') === 'failed') {
            return view('echec');
        }
        //On vérifie le statut du paiement via l'API Stripe
        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $intent = PaymentIntent::retrieve($request->input('payment_intent'));
            //On vérifie le satut du paiement
            if ($intent->status !== 'succeeded') {
                return view('echec');
            }
        } catch (\Exception $e) {
            //Une exception est levée, on revient en arrière
            return view('echec');
        }

        $idClient = auth()->id();

        $idMagasin = session('idnommagasin');
        $idModeLivraison = session('idmodelivraison'); 
        $idAdresseFacturation = session('adresse_facturation');
        if ($idModeLivraison == 1){
            $idadresselivraison = session('adresse_livraison');
            $commande = Commande::create([
            'idnommagasin' => $idMagasin,
            'idmodelivraison' => $idModeLivraison,
            'idadresse' => $idAdresseFacturation,
            'adr_idadresse' => $idadresselivraison,
            'idclient' => $idClient,
            'fraisdeport' => $fraisLivraison
        ]);
        }else {
            $commande = Commande::create([
            'idnommagasin' => $idMagasin,
            'idmodelivraison' => $idModeLivraison,
            'idadresse' => $idAdresseFacturation,
            'adr_idadresse' => null,
            'idclient' => $idClient,
            'fraisdeport' => $fraisLivraison
        ]);
        }
            

        

        //On retire les quantités dans le stock
        foreach ($panierCookie as $item) {
            $article = Article::find($item['idarticle']);
            $quantite = $item['quantite'];
            $lignePanier = LignePanier::create([
                'idarticle' => $item['idarticle'],
                'idclient' => $idClient,
                'idcommande' => $commande->idcommande,
                'qtepanier' => $item['quantite']
            ]);
            
            if ($article) {
                $article->decrement('qtestock', $quantite);
            }
        }
        session()->forget('idnommagasin');

        Cookie::queue(Cookie::forget('panier'));
        Cookie::queue(Cookie::forget('codepromo'));

        
        return view('success');
    }
}
