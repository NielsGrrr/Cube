@extends('layouts.app')

@section('content')
<div class="dashboard-container" style="justify-content: center; padding-top: 4rem;">
    <main class="dashboard-content-area" style="width: 100%; max-width: 900px; margin: 0 auto;">
        
        <h1 style="text-align: center; margin-bottom: 2rem;">CRÉATION DE COMPTE</h1>

        <form method="POST" action="{{ route('register') }}" class="cube-form">
            @csrf

            {{-- 1. CIVILITÉ (Votre boucle foreach) --}}
            <section class="radio-group" style="justify-content: center; margin-bottom: 2rem;">
                @foreach($civilites as $civ)
                    {{-- J'ai mis l'input DANS le label pour que le clic marche mieux --}}
                    <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem;">
                        <input type="radio" 
                               name="civilite" 
                               id="{{ $civ->nomcivilite }}" 
                               value="{{ $civ->idcivilite }}" 
                               {{ old('civilite') == $civ->idcivilite ? 'checked' : '' }}
                               style="accent-color: var(--cube-red); transform: scale(1.2);">
                        
                        <span>{{ $civ->nomcivilite }}</span>
                    </label>
                @endforeach
            </section>
            @error('civilite') <p class="text-danger" style="text-align: center">{{ $message }}</p> @enderror

            {{-- 2. PRÉNOM & NOM --}}
            <section class="form-row">
                <div class="form-col">
                    <label for="prenom">Prénom *</label>
                    <input type="text" name="prenom" value="{{ old('prenom') }}" required/>
                    @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-col">
                    <label for="nom">Nom *</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" required>
                    @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </section>

            {{-- 3. EMAIL & MOT DE PASSE (Renommé en password) --}}
            <section class="form-row">
                <div class="form-col">
                    <label for="email">E-mail *</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="highlight-input" required/>
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-col">
                    <label for="password">Mot de passe *</label>
                    <input type="password" name="password" required/>
                    <small class="input-help">Au moins 8 caractères</small>
                    @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </section>
            
            {{-- 4. CONFIRMATION MDP & DATE --}}
            <section class="form-row">
                <div class="form-col">
                    <label for="password_confirmation">Confirmer le mot de passe *</label>
                    <input type="password" name="password_confirmation" required/>
                </div>

                <div class="form-col">
                    <label for="datenaissance">Date de naissance (optionnel)</label>
                    <input type="date" name="datenaissance" value="{{ old('datenaissance') }}" style="width: auto;">
                    @error('datenaissance') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </section>
            
            {{-- 5. CHECKBOXES --}}
            <div class="checkbox-group" style="margin-top: 2rem; border-top: 1px solid #eee; padding-top: 1.5rem;">
                
                {{-- Case CGU Obligatoire --}}
                <label>
                    <input type="checkbox" name="cgu" required style="accent-color: var(--cube-red);">
                    <span>J'accepte les conditions générales. *</span>
                </label>
                @error('cgu') <span class="text-danger">{{ $message }}</span> @enderror

                {{-- Votre case Newsletter --}}
                <label>
                    <input type="checkbox" name="newsletter" {{ old('newsletter') ? 'checked' : '' }} style="accent-color: var(--cube-red);">
                    <span>Newsletter</span>
                </label>
            </div>
            
            {{-- 6. BOUTON --}}
            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">
                Créer
            </button>
            
            <div style="text-align: center; margin-top: 1rem;">
                <a href="{{ route('login') }}" style="text-decoration: underline;">J'ai déjà un compte</a>
            </div>

        </form>
    </main>
</div>
@endsection