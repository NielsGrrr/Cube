@extends('layouts.app')


@section('content')

<style>
    .support-banner {
        margin-top: 40px;
        padding: 30px;
        background-color: #f8fafc; /* Gris très clair */
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }

    .support-banner p {
        font-size: 1.1rem;
        color: #475569;
        margin: 0;
        font-weight: 500;
    }

    .btn-support {
        display: inline-block;
        background-color : red; /* Bleu pro */
        color: white !important;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .btn-support:hover {
        background-color: red;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
</style>
<div class="container">
    <div class="order-container">
        
        <h1>VOTRE COMMANDE</h1>
        
        <div class="order-meta">
            <p><strong>Commande n°{{ $commande->idcommande }}</strong></p>
            <p>
                <strong>Mode livraison : </strong>{{ $commande->modedelivraison->nommodelivraison }}<br>
                <strong>Moyen de paiement : </strong> Carte Bancaire / PayPal <br>
                <strong>Etat : </strong> {{ $commande->histo->last()->nometat ?? "Archivée"}}
            </p>
        </div>

        <h3>SUIVRE VOTRE COMMANDE PAS À PAS</h3>
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>État</th>
                </tr>
            </thead>
            <tbody>
                    @foreach($commande->histo as $historique)
                    <tr>
                        <td style="width: 20%;">
                            {{ $historique->date->datedate}}
                        </td>
                        <td>
                            {{ $historique->nometat }}
                        </td>
                    </tr>
                    @endforeach
            </tbody>
        </table>

        <hr style="border-top: 1px solid #eee; margin: 40px 0;">

        <div class="row">
            <div class="col-md-6">
                <h4>Adresse de Facturation</h4>
                <p>{{$commande->adresselivraison->rue}}, {{$commande->adresselivraison->codepostal}} {{$commande->adresselivraison->ville}}, {{$commande->adresselivraison->pays}}</p>
            </div>
            
           
        </div>

        <hr style="border-top: 1px solid #eee; margin: 40px 0;">

        <h3>Articles commandés</h3>
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th class="text-center">Quantité</th>
                    <th class="text-end" style="text-align: right;">Prix unitaire</th>
                    <th class="text-end" style="text-align: right;">Prix total</th>
                </tr>
            </thead>
            <tbody>
                @php $sousTotal = 0; @endphp
                @foreach($commande->articles as $article)
                    @php 
                        // Si tu n'as pas de quantité dans la table pivot, on assume 1
                        $quantite = $article->pivot->quantite ?? 1; 
                        $prixLigne = $article->prix * $quantite;
                        $sousTotal += $prixLigne;
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $article->nomarticle }}</strong><br>
                            <small class="text-muted">Réf: {{ $article->reference ?? 'N/A' }}</small>
                        </td>
                        <td class="text-center" style="text-align: center;">{{ $quantite }}</td>
                        <td class="text-end" style="text-align: right;">{{ number_format($article->prix, 2, ',', ' ') }} €</td>
                        <td class="text-end" style="text-align: right;">{{ number_format($prixLigne, 2, ',', ' ') }} €</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals-section">
            <div class="totals-row">
                <span>Sous-total</span>
                <span>{{ number_format($sousTotal, 2, ',', ' ') }} €</span>
            </div>
            <div class="totals-row">
                <span>Frais de livraison</span>
                <span>{{ number_format($commande->fraisdeport, 2, ',', ' ') }} €</span>
            </div>
            {{-- Exemple de TVA calculée à la volée (20%) --}}
            <div class="totals-row">
                <span>Taxes (20%)</span>
                <span>{{ number_format(($sousTotal + $commande->fraisdeport) * 0.20, 2, ',', ' ') }} €</span>
            </div>
            <div class="totals-row final-total">
                <span>Total</span>
                <span>{{ number_format(($sousTotal + $commande->fraisdeport), 2, ',', ' ') }} €</span>
            </div>
        </div>


        <div class="support-banner">
            <p>Besoin d'aide ou de faire marcher une garantie ?</p>
            <a href="{{ route('contact') }}" class="btn-support">
                Contactez-nous !
            </a>
        </div>

        <hr style="border-top: 1px solid #eee; margin: 40px 0;">

        <div class="row" style="margin-top: 40px;">
            <div class="col-md-6">
                <a href="{{ url()->previous() }}" class="btn btn-secondary" style="padding: 10px 20px;">
                    &larr; Retour à la liste
                </a>
            </div>
            
        </div>

    </div>
</div>

<style>

/* Effrayant Gemini  */

body {
    font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    color: #333;
    background-color: #f9f9f9;
}

.order-container {
    background: #fff;
    padding: 40px;
    margin-top: 30px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    max-width: 900px;
    margin-left: auto;
    margin-right: auto;
}

h1 {
    font-weight: 800;
    text-transform: uppercase;
    font-style: italic;
    font-size: 24px;
    margin-bottom: 30px;
    letter-spacing: 1px;
}

h3, h4 {
    font-size: 16px;
    font-weight: 700;
    text-transform: uppercase;
    margin-top: 30px;
    margin-bottom: 15px;
    color: #222;
}

.order-meta {
    font-size: 14px;
    margin-bottom: 20px;
    border-bottom: 1px solid #eee;
    padding-bottom: 20px;
}

.order-meta strong {
    font-weight: 700;
}

.table-custom {
    width: 100%;
    margin-bottom: 1rem;
    background-color: transparent;
    font-size: 14px;
    border-collapse: collapse; 
}

.table-custom th {
    border-top: none;
    border-bottom: 1px solid #ddd;
    font-weight: 700;
    padding: 12px 8px;
    text-align: left;
}

.table-custom td {
    padding: 12px 8px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.status-badge {
    display: inline-block;
    padding: 5px 10px;
    color: white;
    font-weight: 700;
    font-size: 13px;
    min-width: 150px;
    text-align: left;
}

.status-livre, .status-expedie {
    background-color: #00c853;
}

.status-paiement {
    background-color: #0288d1;
}

.status-attente {
    background-color: #311b92;
}

.totals-section {
    width: 100%;
    max-width: 350px;
    margin-left: auto;
    margin-top: 20px;
}

.totals-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.totals-row.final-total {
    font-weight: 700;
    font-size: 16px;
    border-top: 2px solid #ddd;
    border-bottom: none;
    margin-top: 10px;
    padding-top: 15px;
}

.btn-action {
    background-color: #e53935;
    color: white;
    border: none;
    padding: 10px 20px;
    font-weight: 600;
    text-transform: none;
    width: 100%;
    margin-bottom: 10px;
    text-align: center;
    display: block;
    text-decoration: none;
    transition: background 0.3s;
}

.btn-action:hover {
    background-color: #b71c1c;
    color: white;
}
</style>
@endsection