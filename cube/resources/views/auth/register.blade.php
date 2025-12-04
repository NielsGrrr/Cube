@extends('layouts.app')

@section('content')
<div class="dashboard-container" style="justify-content: center; padding-top: 4rem;">
    <main class="dashboard-content-area" style="width: 100%; max-width: 900px; margin: 0 auto;">
        
        <h1 style="text-align: center; margin-bottom: 2rem;">CRÉATION DE COMPTE</h1>

        <form method="POST" action="{{ route('register') }}" class="cube-form">
            @csrf

            {{-- 1. CIVILITÉ --}}
            <section class="radio-group">
                
                {{-- Le Petit Titre --}}
                <label>Civilité</label>

                {{-- Les Boutons (dans une div à part pour rester côte à côte) --}}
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

                @error('civilite') 
                    <p class="text-danger">{{ $message }}</p> 
                @enderror
            </section>
            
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

            {{-- 3. EMAIL & DATE --}}
            <section class="form-row">
                <div class="form-col">
                    <label for="email">E-mail *</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="highlight-input" required/>
                    <small class="input-help">exemple@domaine.com</small>
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-col">
                    <label for="datenaissance">Date de naissance (optionnel)</label>
                    <input type="date" name="datenaissance" value="{{ old('datenaissance') }}" style="width: auto;">
                    @error('datenaissance') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </section>

            {{-- 4. MDP & CONFIRMATION MDP --}}
            <section class="form-row">
                <div class="form-col">
                    <label for="motdepasse">Mot de passe *</label>
                    <input type="password" name="motdepasse" required/>
                    <small class="input-help">Au moins 8 caractères</small>
                    @error('motdepasse') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            
                <div class="form-col">
                    <label for="motdepasse_confirmation">Confirmer le mot de passe *</label>
                    <input type="password" name="motdepasse_confirmation" required/>
                </div>
            </section>
            
            {{-- 5. CHECKBOXES --}}
            <div class="checkbox-group">
                {{-- Checkbox 1 : CGU --}}
                <label>
                    <input type="checkbox" name="cgu" required>
                    <span>
                        J'accepte les <a href="#">conditions générales</a>. *
                    </span>
                </label>
                @error('cgu') <span class="text-danger">{{ $message }}</span> @enderror

                {{-- Checkbox 2 : Newsletter --}}
                <label>
                    <input type="checkbox" name="newsletter" {{ old('newsletter') ? 'checked' : '' }}>
                    <span>Recevoir la newsletter CUBE.</span>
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