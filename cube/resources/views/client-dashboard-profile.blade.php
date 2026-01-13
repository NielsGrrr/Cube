@extends('layouts.dashboard')

{{-- Page de modification des données personnelles --}}
@section('dashboard-content')
@php
    $client = Auth::user();
@endphp

<div class="dashboard-container">
    <main class="dashboard-content-area">
        
        <h2>Mes informations personnelles</h2>

        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 1rem; margin-bottom: 1rem; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/mon-compte/update') }}" class="cube-form">
            @csrf

            <section class="radio-group">
                <label>Civilité</label>
                <div class="radio-options">
                    @foreach($civilites as $civ)
                        <label>
                            <input type="radio" 
                                   name="civilite" 
                                   value="{{ $civ->idcivilite }}" 
                                   {{ old('civilite', $client->idcivilite) == $civ->idcivilite ? 'checked' : '' }}>
                            <span>{{ $civ->nomcivilite }}</span>
                        </label>
                    @endforeach
                </div>
                @error('civilite') <p class="text-danger">{{ $message }}</p> @enderror
            </section>
            
            <section class="form-row">
                <div class="form-col">
                    <label for="prenom">Prénom *</label>
                    <input type="text" name="prenom" value="{{ old('prenom', $client->prenomclient) }}" required/>
                    @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-col">
                    <label for="nom">Nom *</label>
                    <input type="text" name="nom" value="{{ old('nom', $client->nomclient) }}" required>
                    @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </section>

            <section class="form-row">
                <div class="form-col">
                    <label for="email">E-mail *</label>
                    <input type="email" name="email" value="{{ old('email', $client->email) }}" class="highlight-input" required/>
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-col">
                    <label for="datenaissance">Date de naissance</label>
                    <input type="date" name="datenaissance" value="{{ old('datenaissance', $client->datenaissance) }}">
                    @error('datenaissance') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </section>

            <section class="form-row">
                <div class="form-col">
                    <label for="mobile">Mobile (pour la 2FA)</label>
                    <input type="text" name="mobile" value="{{ old('mobile', $client->mobile) }}" placeholder="+33 6 12 34 56 78">
                    @error('mobile') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </section>

            @if($client->mobile)
            <div class="checkbox-group" style="margin-bottom: 15px; background: #e3f2fd; padding: 10px; border-left: 4px solid #2196f3;">
                <label>
                    <input type="checkbox" name="is_2fa_enabled" {{ old('is_2fa_enabled', $client->is_2fa_enabled) ? 'checked' : '' }}>
                    <span style="font-weight: bold; color: #0d47a1;">Activer la double authentification (2FA) par SMS</span>
                </label>
                <p style="margin: 5px 0 0 25px; font-size: 0.85em; color: #555;">Un code de vérification vous sera envoyé à chaque connexion.</p>
            </div>
            @else
            <div style="margin-bottom: 15px; padding: 10px; background: #f5f5f5; border-left: 4px solid #9e9e9e; color: #666;">
                 Ajoutez un numéro de mobile pour activer la double authentification (2FA).
            </div>
            @endif
            
            <div class="checkbox-group">
                <label>
                    <input type="checkbox" name="newsletter" {{ old('newsletter', $client->newsletter) ? 'checked' : '' }}>
                    <span>Recevoir la newsletter CUBE.</span>
                </label>
            </div>
            
            <button type="submit" class="btn-primary">
                Mettre à jour mon profil
            </button>

            <a href="{{ url('/mon-compte/reinitialiser-mdp') }}" class="btn-black">
                Réinitialiser mon mot de passe
            </a>

        </form>
    </main>
</div>
@endsection