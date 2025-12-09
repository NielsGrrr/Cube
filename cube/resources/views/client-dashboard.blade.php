@extends('layouts.dashboard')

@section('dashboard-content')

    {{-- Fil d'ariane (Breadcrumb) --}}
    <div class="dashboard-breadcrumb">
        <a href="{{ url('/') }}">ACCUEIL</a> <span>></span> <span class="current">VOTRE COMPTE</span>
    </div>

    {{-- Grille des 4 Cartes Principales --}}
    <div class="dashboard-grid">

        {{-- CARTE 1 : MON PROFIL --}}
        <div class="dashboard-card">
            <h3>MON PROFIL</h3>
            <div class="card-body">
                <p class="user-name">
                    {{ $client->prenomclient }} {{ $client->nomclient }}
                </p>

                @if($client->adresses->isEmpty())
                    <a href="{{ url('/mon-compte/adresses/ajouter') }}" class="card-link">
                        Ajouter ma première adresse
                    </a>
                @else
                    @foreach ($client->adresses as $adresse)
                        {{ $adresse->rue }}
                        <br>
                        {{ $adresse->codepostal }} {{ $adresse->ville }}
                        <br>
                    @endforeach
                    <a href="{{ url('/mon-compte/adresses/ajouter') }}" class="card-link">
                        Ajouter une adresse</a>
                @endif
            </div>
        </div>

        {{-- CARTE 2 : MES COMMANDES --}}
        <div class="dashboard-card">
            <h3>MES COMMANDES</h3>
            <div class="card-body">
                <a href="#" class="card-link">
                    <span class="arrow">▶</span> Voir toutes mes commandes
                </a>
            </div>
        </div>

        {{-- CARTE 3 : MES VÉLOS --}}
        <div class="dashboard-card">
            <h3>MES VÉLOS</h3>
            <div class="card-body">
                <p class="info-text">Vous n'avez pas enregistré de vélo</p>
                <a href="#" class="card-link">
                    <span class="arrow">▶</span> Enregistrer un vélo
                </a>
            </div>
        </div>

        {{-- CARTE 4 : DONNÉES PERSONNELLES --}}
        <div class="dashboard-card">
            <div class="card-body centered">
                {{-- Icône Bonhomme (SVG simplifié ou caractère) --}}
                <div class="big-icon">👤</div>
                <a href="{{ url('/mon-compte/export') }}" class="card-title-link">
                    MES DONNÉES PERSONNELLES
                </a>
                <a href="{{ url('/mon-compte/delete') }}" 
                class="text-danger" 
                style="font-size: 0.8rem; margin-top: 10px; display: block;"
                onclick="return confirm('ATTENTION : Cette action est irréversible.\n\nÊtes-vous sûr de vouloir supprimer définitivement votre compte et toutes vos données ?');">
                    Demander la suppression de mes données
                </a>
            </div>
        </div>

    </div>

    {{-- CARTE 5 : CARTES SAUVEGARDÉES (En bas, centrée) --}}
    <div class="dashboard-grid single-row">
        <div class="dashboard-card small-card">
            <div class="card-body centered">
                <div class="big-icon">💳</div>
                <span class="card-title-text">CARTES SAUVEGARDÉES</span>
            </div>
        </div>
    </div>

@endsection