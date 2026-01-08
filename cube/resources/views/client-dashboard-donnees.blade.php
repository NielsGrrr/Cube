@extends('layouts.dashboard')

{{-- Page de gestion des données personnelles --}}
@section('dashboard-content')

    <div class="gdpr-container">

        <div class="dashboard-breadcrumb">
            <a href="{{ url('/') }}">ACCUEIL</a>
            <span class="separator">></span>
            <span>MES DONNÉES PERSONNELLES</span>
        </div>

        <br>

        <div class="section-export">
            <h1 class="gdpr-title">ACCÈS À MES DONNÉES</h1>

            <p class="gdpr-text">
                A tout moment, vous avez le droit de récupérer les données que vous avez fournies sur notre site. Cliquez
                sur "Exporter mes données" pour télécharger automatiquement une copie de vos données personnelles dans un
                fichier csv.
            </p>

            <div class="actions-row">
                <a href="{{ url('/mon-compte/export') }}" class="btn-export">EXPORTER MES DONNÉES EN CSV</a>
            </div>
        </div>

        <br><br>

        <div class="section-rectification">
            <h2 class="gdpr-title">DEMANDE DE RECTIFICATION ET D'EFFACEMENT</h2>

            <p class="gdpr-text">
                Vous avez le droit de modifier toutes les informations personnelles figurant sur la page "Mon compte". Pour
                toute autre demande que vous pourriez avoir concernant la rectification et/ou l'effacement de vos données
                personnelles, veuillez nous contacter via notre
                <a href="{{ url('/contact') }}" class="link-blue">formulaire de contact</a>.
                Nous examinerons votre demande et vous répondrons dans les plus brefs délais.
            </p>
        </div>

    </div>

@endsection