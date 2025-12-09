@extends('layouts.app')

@section('content')
{{-- Utilise la classe .guest-layout pour centrer sur la page (comme le login) --}}
<div class="guest-layout">
    
    {{-- Utilise .auth-card pour le cadre blanc et l'ombre --}}
    <main class="auth-card" style="max-width: 800px;"> {{-- Un peu plus large que le login car 2 colonnes --}}
        
        <h1 class="auth-title">CRÉATION DE COMPTE</h1>

        <form method="POST" action="{{ route('register') }}" class="cube-form">
            @csrf

            {{-- 1. CIVILITÉ --}}
            <div class="radio-group">
                <label>Civilité</label>
                <div class="radio-options">
                    @foreach($civilites as $civ)
                        <label>
                            <input type="radio" 
                                   name="civilite" 
                                   value="{{ $civ->idcivilite }}" 
                                   {{ old('civilite') == $civ->idcivilite ? 'checked' : '' }}>
                            <span>{{ $civ->nomcivilite }}</span>
                        </label>
                    @endforeach
                </div>
                @error('civilite') <p class="text-danger">{{ $message }}</p> @enderror
            </div>
            
            {{-- 2. PRÉNOM & NOM --}}
            <div class="form-row">
                <div class="form-col">
                    <label for="prenom">Prénom *</label>
                    <input type="text" name="prenom" value="{{ old('prenom') }}">
                    @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-col">
                    <label for="nom">Nom *</label>
                    <input type="text" name="nom" value="{{ old('nom') }}">
                    @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- 3. EMAIL & DATE --}}
            <div class="form-row">
                <div class="form-col">
                    <label for="email">E-mail *</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="highlight-input">
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-col">
                    <label for="datenaissance">Date de naissance</label>
                    <input type="date" name="datenaissance" value="{{ old('datenaissance') }}">
                    @error('datenaissance') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- 4. MOTS DE PASSE --}}
            <div class="form-row">
                <div class="form-col">
                    <label for="motdepasse">Mot de passe *</label>
                    <input type="password" name="motdepasse">
                    <small class="input-help">Au moins 12 caractères</small>
                    <small class="input-help">Au moins une majuscule</small>
                    <small class="input-help">Au moins une minuscule</small>
                    <small class="input-help">Au moins un chiffre</small>
                    <small class="input-help">Au moins un caractère spécial (!, @, #, $, %, ^, &, *)</small>
                    @error('motdepasse') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            
                <div class="form-col">
                    <label for="motdepasse_confirmation">Confirmer le mot de passe *</label>
                    <input type="password" name="motdepasse_confirmation">
                    @error('motdepasse_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            
            {{-- 5. CHECKBOXES --}}
            <div class="checkbox-group">
                <label>
                    <input type="checkbox" name="cgu" required>
                    <span>
                        J'accepte les <a href="#">conditions générales</a>. *
                    </span>
                </label>
                @error('cgu') <span class="text-danger">{{ $message }}</span> @enderror

                <label>
                    <input type="checkbox" name="newsletter" {{ old('newsletter') ? 'checked' : '' }}>
                    <span>Recevoir la newsletter CUBE.</span>
                </label>
            </div>
            
            {{-- 6. BOUTON --}}
            <button type="submit" class="btn-primary btn-full">
                CRÉER MON COMPTE
            </button>
            
            {{-- 7. FOOTER --}}
            <div class="auth-footer">
                <p>Vous avez déjà un compte ?</p>
                <a href="{{ route('login') }}" class="link-register">
                    Connectez-vous ici
                </a>
            </div>

        </form>
    </main>
</div>
@endsection