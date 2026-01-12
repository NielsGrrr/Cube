@extends('layouts.app')

<link rel="stylesheet" href="{{asset('css/stylePolitiqueCookies.css')}}">

@section('content')
<div class="cookies-policy-container">
    <div class="cookies-policy-wrapper">
        <h1 class="main-title">Politique de gestion des cookies</h1>
        
        <p class="last-update">Dernière mise à jour : {{ date('d/m/Y') }}</p>

        <section class="policy-section">
            <h2 class="section-title">1. Qu'est-ce qu'un cookie ?</h2>
            <p class="section-text">
                Un cookie est un petit fichier texte stocké sur votre ordinateur, tablette ou smartphone lorsque vous visitez notre site web. Les cookies nous permettent de reconnaître votre appareil et de mémoriser vos préférences pour améliorer votre expérience de navigation sur cube-bikes.fr.
            </p>
        </section>

        <section class="policy-section">
            <h2 class="section-title">2. Types de cookies utilisés</h2>
            
            <div class="cookie-type">
                <h3 class="subsection-title">2.1 Cookies strictement nécessaires</h3>
                <p class="section-text">
                    Ces cookies sont essentiels au fonctionnement du site. Ils vous permettent de naviguer sur le site et d'utiliser ses fonctionnalités de base comme l'accès aux zones sécurisées.
                </p>
                <ul class="cookie-list">
                    <li>Cookie de session (PHPSESSID) - Durée : session</li>
                    <li>Cookie de consentement (cookie_consent) - Durée : 12 mois</li>
                    <li>Cookie CSRF - Durée : 2 heures</li>
                </ul>
            </div>

            <div class="cookie-type">
                <h3 class="subsection-title">2.2 Cookies de performance</h3>
                <p class="section-text">
                    Ces cookies collectent des informations sur la façon dont les visiteurs utilisent notre site, notamment les pages les plus visitées et les messages d'erreur éventuels. Sur ce site, nous n'utilisons pas ce type de cookie.
                </p>
            </div>

            <div class="cookie-type">
                <h3 class="subsection-title">2.3 Cookies de fonctionnalité</h3>
                <p class="section-text">
                    Ces cookies permettent au site de se souvenir de vos choix (comme votre nom d'utilisateur, votre langue ou votre région) pour vous offrir une expérience plus personnalisée.
                </p>
                <ul class="cookie-list">
                    <li>Panier d'achat - Durée : 30 jours</li>
                </ul>
            </div>

            <div class="cookie-type">
                <h3 class="subsection-title">2.4 Cookies marketing et publicitaires</h3>
                <p class="section-text">
                    Ces cookies sont utilisés pour diffuser des publicités pertinentes pour vous et vos intérêts. Ils servent également à limiter le nombre de fois où vous voyez une publicité et à mesurer l'efficacité des campagnes publicitaires. Nous n'utilisons pas ce type de cookies.
                </p>
            </div>
        </section>

        <section class="policy-section">
            <h2 class="section-title">3. Gestion de vos préférences</h2>
            <p class="section-text">
                Vous pouvez à tout moment modifier vos préférences concernant les cookies en cliquant sur le bouton flottant en bas à droite de la page ou en accédant aux paramètres de votre navigateur.
            </p>

            <p class="section-text">
                Vous pouvez également configurer votre navigateur pour refuser tous les cookies ou vous avertir lorsqu'un cookie est envoyé :
            </p>
            <ul class="browser-list">
                <li><a href="https://support.google.com/chrome/answer/95647" class="external-link" target="_blank" rel="noopener noreferrer">Google Chrome</a></li>
                <li><a href="https://support.mozilla.org/fr/kb/activer-desactiver-cookies" class="external-link" target="_blank" rel="noopener noreferrer">Mozilla Firefox</a></li>
                <li><a href="https://support.apple.com/fr-fr/guide/safari/sfri11471/mac" class="external-link" target="_blank" rel="noopener noreferrer">Safari</a></li>
                <li><a href="https://support.microsoft.com/fr-fr/microsoft-edge" class="external-link" target="_blank" rel="noopener noreferrer">Microsoft Edge</a></li>
            </ul>
            
            <p class="section-text warning-text">
                Veuillez noter que la désactivation de certains cookies peut affecter le fonctionnement du site et votre expérience utilisateur.
            </p>
        </section>

        <section class="policy-section">
            <h2 class="section-title">4. Cookies tiers</h2>
            <p class="section-text">
                Aucun des cookies sur notre site ne sont placés par des services tiers pour nous aider à analyser l'utilisation du site, diffuser des publicités ciblées ou intégrer des contenus de réseaux sociaux.
            </p>
        </section>

        <section class="policy-section">
            <h2 class="section-title">5. Durée de conservation</h2>
            <p class="section-text">
                La durée de conservation des cookies varie selon leur type et leur finalité. Les cookies de session sont supprimés lorsque vous fermez votre navigateur, tandis que les cookies persistants restent sur votre appareil pendant une période définie (de quelques jours à plusieurs années).
            </p>
        </section>

        <section class="policy-section">
            <h2 class="section-title">6. Mise à jour de cette politique</h2>
            <p class="section-text">
                Nous pouvons mettre à jour cette politique de cookies de temps à autre pour refléter les changements dans nos pratiques ou pour d'autres raisons opérationnelles, légales ou réglementaires. Nous vous encourageons à consulter régulièrement cette page.
            </p>
        </section>

        <section class="policy-section">
            <h2 class="section-title">7. Contact</h2>
            <p class="section-text">
                Pour toute question concernant notre utilisation des cookies, vous pouvez nous contacter en cliquant sur le lien en bas de page.
            </p>
        </section>
    </div>
</div>
@endsection