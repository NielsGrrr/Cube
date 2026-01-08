@extends('layouts.dashboard')

{{-- Page de liste des adresses --}}
@section('dashboard-content')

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
                    {{-- Mettre à jour une adresse --}}
                    <a href="{{ url('/mon-compte/adresses/edit/' . $adresse->idadresse) }}" class="action-btn edit">
                        Mettre à jour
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