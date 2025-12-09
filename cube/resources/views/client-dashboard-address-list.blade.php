@extends('layouts.dashboard')

@section('dashboard-content')
    {{-- FIL D'ARIANE --}}
    <div class="dashboard-breadcrumb">
        <a href="{{ url('/') }}">ACCUEIL</a> 
        <span>></span> 
        <a href="{{ url('/mon-compte') }}" style="color:#666; text-decoration: none;">VOTRE COMPTE</a> 
        <span>></span> 
        <span style="color:black;">MES ADRESSES</span>
    </div>

    {{-- LISTE DES ADRESSES --}}
    <div class="address-list">
        @foreach($client->adresses as $adresse)
            <div class="address-card">
                <h3>MON ADRESSE</h3>
                
                <div class="address-details">
                    <strong>{{ $client->prenomclient }} {{ $client->nomclient }}</strong><br>
                    {{ $adresse->rue }}<br>
                    {{ $adresse->codepostal }} {{ $adresse->ville }}<br>
                    {{ $adresse->pays }}<br>
                </div>

                <div class="address-actions">
                    {{-- LIEN MODIFIER (À créer dans web.php si inexistant) --}}
                    {{-- URL supposée : /mon-compte/adresses/edit/{idAdresse} --}}
                    <a href="{{ url('/mon-compte/adresses/edit/'.$adresse->idadresse) }}" class="action-btn edit">
                        ✎ Mettre à jour
                    </a>
                    
                    {{-- LIEN SUPPRIMER --}}
                    {{-- URL : /mon-compte/address/delete/{idAdresse} --}}
                    <a href="{{ url('/mon-compte/adresses/delete/'.$adresse->idadresse) }}" 
                       class="action-btn delete"
                       onclick="return confirm('Supprimer cette adresse ?')">
                        🗑 Supprimer
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    {{-- BOUTON CRÉER --}}
    {{-- URL : /mon-compte/adresses/ajouter --}}
    <a href="{{ url('/mon-compte/adresses/ajouter') }}" class="btn-create-address">
        Créer une nouvelle adresse
    </a>
@endsection