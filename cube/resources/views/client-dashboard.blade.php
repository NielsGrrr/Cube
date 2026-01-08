@extends('layouts.dashboard')

@section('dashboard-content')

    <div class="dashboard-breadcrumb">
        <a href="{{ url('/') }}">ACCUEIL</a> <span>></span> <span class="current">VOTRE COMPTE</span>
    </div>

    <div class="dashboard-grid">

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

        <div class="dashboard-card">
            <h3>MES COMMANDES</h3>
            <div class="card-body">
                <a href="{{ url('/mon-compte/commandes') }}" class="card-link">
                    <span class="arrow">▶</span> Voir toutes mes commandes
                </a>
            </div>
        </div>

        <div class="dashboard-card">
            <h3>MES VÉLOS</h3>
            <div class="card-body">
                <p class="info-text">Vous n'avez pas enregistré de vélo</p>
                <a href="#" class="card-link">
                    <span class="arrow">▶</span> Enregistrer un vélo
                </a>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-body centered">
                <div class="big-icon">👤</div>
                <a href="{{ url('/mon-compte/donnees') }}" class="card-title-link">
                    MES DONNÉES PERSONNELLES
                </a>
                <a href="{{ url('/mon-compte/reinitialiser-mdp') }}" class="card-link">
                    Réinitialiser mon mot de passe
                </a>
                <a href="{{ url('/mon-compte/delete') }}" 
                class="text-danger" 
                onclick="return confirm('ATTENTION : Cette action est irréversible.\n\nÊtes-vous sûr de vouloir supprimer définitivement votre compte et toutes vos données ?');">
                    Supprimer définitivement mon compte client
                </a>
            </div>
        </div>

    </div>

    <div class="dashboard-grid single-row">
        <div class="dashboard-card small-card">
            <div class="card-body centered">
                <div class="big-icon">💳</div>
                <span class="card-title-text">CARTES SAUVEGARDÉES</span>
            </div>
        </div>
    </div>

@endsection