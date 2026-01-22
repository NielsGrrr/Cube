@extends('layouts.app')

@section('content')

    <div style="background-color: red; text-align : center; color : white; font-weight: bold; font-size: 1.5em; padding : 20px; margin-bottom: 20px;">
        Choisir une adresse de facturation
    </div>
    <div class="address-list" style="margin-left : 20px">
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
                    {{-- Mettre à jour une adresse --}}
                    <a href="{{ url('/livraison-domicile/choose/facturation/' . $adresse->idadresse) }}" class="action-btn edit">
                        Choisir
                    </a>

                    {{-- Supprimer une adresse --}}
                    <a href="{{ url('/mon-compte/adresses/delete/' . $adresse->idadresse) }}" class="action-btn delete" 
                        onclick="return confirm('Supprimer cette adresse ?')">
                        Supprimer
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Ajouter une adresse --}}
    <a href="{{ url('/mon-compte/adresses/ajouter') }}" class="btn-create-address">
        Créer une nouvelle adresse
    </a>
@endsection