@extends('layouts.dashboard')

@section('dashboard-content')
@php
    $client = Auth::user();
@endphp

<div class="dashboard-container">
    <main class="dashboard-content-area">
        
        <h2>Mes informations personnelles</h2>

        {{-- Message de succès --}}
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 1rem; margin-bottom: 1rem; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/mon-compte/update') }}" class="cube-form">
            @csrf

            {{-- 1. CIVILITÉ --}}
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
            
            {{-- 2. PRÉNOM & NOM --}}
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

            {{-- 3. EMAIL & DATE --}}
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
            
            {{-- 5. NEWSLETTER --}}
            <div class="checkbox-group">
                <label>
                    <input type="checkbox" name="newsletter" {{ old('newsletter', $client->newsletter) ? 'checked' : '' }}>
                    <span>Recevoir la newsletter CUBE.</span>
                </label>
            </div>
            
            {{-- 6. BOUTON --}}
            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">
                Mettre à jour mon profil
            </button>

        </form>
    </main>
</div>
@endsection