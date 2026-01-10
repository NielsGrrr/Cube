@extends('layouts.app')

<link rel="stylesheet" href="{{asset('css/stylePolitiqueConfidentialite.css')}}">

@section('content')
<div class="privacy-container">
    <h1>Protection des données</h1>

    <details>
        <summary>Type de données collectées</summary>
        <div class="privacy-content">
            <h3>Les données que vous renseignez</h3>
            <p>Création de Compte Utilisateur.</p>
            
            <h3>Utilisation des services</h3>
            <p>Nous enregistrons via des cookies des données d’utilisation (recherche, chatbot, paiement). Nous collectons également des données techniques sur votre connexion et vos appareils.</p>
        </div>
    </details>

    <details>
        <summary>Utilisation de vos données</summary>
        <div class="privacy-content">
            <h3>Exécution du contrat</h3>
            <ul>
                <li>Gestion de votre Compte Utilisateur</li>
                <li>Assistance Service clients via IA</li>
                <li>Paiements sécurisés (Paypal, Stripe)</li>
                <li>Suivi de livraison et facturation</li>
            </ul>

            <h3>Intérêt légitime & Légal</h3>
            <p>Lutte contre la fraude, gestion de la comptabilité et garanties SAV.</p>
        </div>
    </details>

    <details>
        <summary>Le responsable de traitement</summary>
        <div class="privacy-content">
            <p><strong>CUBE France :</strong> 22 rue Boissy d’Anglais, 75008 Paris. (contact@cube.fr)</p>
            <p><strong>Délégué :</strong> Imâd BASSIM, 11 impasse de la côte Nord, 74100 Vétraz-Monthoux.</p>
        </div>
    </details>

    <details>
        <summary>Destinataire des données</summary>
        <div class="privacy-content">
            <h3>Partenaires logistiques et techniques</h3>
            <ul>
                <li>Paiements : Paypal et Stripe</li>
                <li>Logistique : La Poste</li>
                <li>Hébergement : Microsoft Azure</li>
            </ul>
        </div>
    </details>

    <details>
        <summary>Durée de conservation</summary>
        <div class="privacy-content">
            <ul>
                <li>Données de compte : 3 ans après la fin de relation commerciale.</li>
                <li>Données économiques : 10 ans.</li>
                <li>Géolocalisation : 1 an.</li>
            </ul>
        </div>
    </details>

    <details>
        <summary>Vos droits</summary>
        <div class="privacy-content">
            <p>Vous disposez d'un droit d'accès, de rectification, de suppression, de limitation, d'opposition et de portabilité de vos données.</p>
            <p>Pour exercer vos droits, rendez-vous dans les "Paramètres" de votre compte ou contactez notre service client.</p>
        </div>
    </details>

    <details>
        <summary>Sécurité de vos données</summary>
        <div class="privacy-content">
            <p>Conformément aux recommandations de l'ANSSI, nous utilisons le chiffrement HTTPS, le hachage des mots de passe et la protection Azure.</p>
        </div>
    </details>
</div>
@endsection