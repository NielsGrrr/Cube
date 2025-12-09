@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    <main class="dashboard-content-area">
        
        <h1>CRÉATION DE COMPTE</h1>

        <form method="POST" action="{{ route('register') }}" class="cube-form">
            @csrf

            <section class="radio-group">
                @foreach($civilites as $civ)
                    <label>
                        <input type="radio" 
                               name="civilite" 
                               id="{{ $civ->nomcivilite }}" 
                               value="{{ $civ->idcivilite }}" 
                               {{ old('civilite') == $civ->idcivilite ? 'checked' : '' }}>
                        
                        <span>{{ $civ->nomcivilite }}</span>
                    </label>
                @endforeach
            </section>
            @error('civilite') <p class="text-danger">{{ $message }}</p> @enderror

            <section class="form-row">
                <div class="form-col">
                    <label for="prenom">Prénom *</label>
                    <input type="text" name="prenom" value="{{ old('prenom') }}"/>
                    @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-col">
                    <label for="nom">Nom *</label>
                    <input type="text" name="nom" value="{{ old('nom') }}">
                    @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </section>

            <section class="form-row">
                <div class="form-col">
                    <label for="email">E-mail *</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="highlight-input"/>
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-col">
                    <label for="motdepasse">Mot de passe *</label>
                    <input type="password" name="motdepasse" required/>
                    <small class="input-help">Au moins 8 caractères</small>
                    @error('motdepasse') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </section>
            
            <section class="form-row">
                <div class="form-col">
                    <label for="motdepasse_confirmation">Confirmer le mot de passe *</label>
                    <input type="password" name="motdepasse_confirmation" />
                </div>

                <div class="form-col">
                    <label for="datenaissance">Date de naissance</label>
                    <input type="date" name="datenaissance" value="{{ old('datenaissance') }}">
                    @error('datenaissance') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </section>
            
            {{-- 5. CHECKBOXES --}}
            <div class="checkbox-group">
                
                {{-- Case CGU Obligatoire --}}
                <label>
                    <input type="checkbox" name="cgu" required>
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
            <button type="submit" class="btn-primary">
                Créer
            </button>
            
            <div>
                <a href="{{ route('login') }}" >J'ai déjà un compte</a>
            </div>

        </form>
    </main>
</div>
@endsection