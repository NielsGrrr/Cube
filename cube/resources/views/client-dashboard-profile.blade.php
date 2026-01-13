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