@extends('layouts.app')

@section('content')
<div class="guest-layout">
    
    <main class="auth-card" style="max-width: 800px;"> 
        
        <h1 class="auth-title">CRÉATION DE COMPTE</h1>

        <form method="POST" action="{{ route('register') }}" class="cube-form">
            <p class="input-help">* Champs obligatoires</p>
            <br>
            @csrf

            <div class="radio-group">
                <label for="civilite">Civilité *</label>
                <div class="radio-options">
                    @foreach($civilites as $civ)
                        <label for="civilite-{{ $civ->idcivilite }}">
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
            
            <div class="form-row">
                <div class="form-col">
                    <label for="prenom">Prénom *</label>
                    <input type="text" name="prenom" value="{{ old('prenom') }}" placeholder="Votre prénom">
                    @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-col">
                    <label for="nom">Nom *</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" placeholder="Votre nom">
                    @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label for="email">E-mail *</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="highlight-input" placeholder="Votre e-mail">
                    <small class="input-help">Format : exemple@domaine.com</small>
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-col">
                    <label for="datenaissance">Date de naissance *</label>
                    <input type="date" name="datenaissance" value="{{ old('datenaissance') }}">
                    @error('datenaissance') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label for="mobile">Mobile (pour la 2FA) *</label>
                    <input type="text" name="mobile" value="{{ old('mobile') }}" placeholder="+33 6 12 34 56 78">
                    @error('mobile') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label for="motdepasse">Mot de passe *</label>
                    <input type="password" name="motdepasse" placeholder="Votre mot de passe">
                    <small class="input-help">Au moins 12 caractères</small>
                    <small class="input-help">Au moins une majuscule</small>
                    <small class="input-help">Au moins une minuscule</small>
                    <small class="input-help">Au moins un chiffre</small>
                    <small class="input-help">Au moins un caractère spécial (!, @, #, $, %, ^, &, *)</small>
                    @error('motdepasse') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            
                <div class="form-col">
                    <label for="motdepasse_confirmation">Confirmer le mot de passe *</label>
                    <input type="password" name="motdepasse_confirmation" placeholder="Confirmer votre mot de passe">
                    @error('motdepasse_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            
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
            
            <button type="submit" class="btn-primary btn-full">
                CRÉER MON COMPTE
            </button>
            <div style="margin-top: 20px; text-align: center;">
    <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
        <span style="height: 1px; background: #ddd; flex: 1;"></span>
        <span style="padding: 0 10px; color: #999; font-size: 0.9rem;">OU</span>
        <span style="height: 1px; background: #ddd; flex: 1;"></span>
    </div>

    <a href="{{ route('auth.google') }}" class="btn-google" style="display: inline-flex; align-items: center; justify-content: center; gap: 10px; background: white; color: #333; border: 1px solid #ccc; padding: 10px 20px; font-weight: 600; text-decoration: none; width: 100%; transition: background 0.2s;">
        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" style="width: 20px; height: 20px;">
        Continuer avec Google
    </a>
</div>
            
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