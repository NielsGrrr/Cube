@extends('layouts.app')

@section('content')
{{-- Conteneur centré verticalement et horizontalement --}}
<div class="guest-layout" style="min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    
    <main class="dashboard-content-area" style="width: 100%; max-width: 500px; padding: 3rem; border: 1px solid #eee; background: white;">
        
        <h1 style="text-align: center; margin-bottom: 2rem; font-size: 1.8rem;">CONNEXION</h1>

        <form method="POST" action="{{ route('login') }}" class="cube-form">
            @csrf

            {{-- Affichage des erreurs (ex: mot de passe incorrect) --}}
            @if ($errors->any())
                <div style="background: #fff5f5; border-left: 4px solid var(--cube-red); padding: 1rem; margin-bottom: 1.5rem;">
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        @foreach ($errors->all() as $error)
                            <li class="text-danger" style="margin: 0;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- 1. E-MAIL --}}
            <div class="form-row" style="grid-template-columns: 1fr; margin-bottom: 1rem;">
                <div class="form-col">
                    <label for="email">E-mail</label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           class="highlight-input" 
                           required autofocus>
                </div>
            </div>

            {{-- 2. MOT DE PASSE --}}
            <div class="form-col" style="margin-bottom: 1.5rem;">
                <label for="password">Mot de passe</label>
                <input type="password" 
                       name="password" 
                       required>
            </div>

            {{-- 3. OPTIONS (Checkbox & Lien Oublié) --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                
                {{-- Checkbox "Se souvenir de moi" --}}
                <div class="checkbox-group" style="margin-top: 0; padding-top: 0; border: none;">
                    <label style="margin-bottom: 0;">
                        <input type="checkbox" name="remember">
                        <span style="font-size: 0.85rem;">Se souvenir de moi</span>
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size: 0.85rem; text-decoration: underline; color: #888;">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            {{-- 4. BOUTON --}}
            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 0;">
                ACCÉDER À MON COMPTE
            </button>

            {{-- 5. LIEN INSCRIPTION --}}
            <div style="text-align: center; margin-top: 2rem; border-top: 1px solid #eee; padding-top: 1.5rem;">
                <p style="margin-bottom: 0.5rem; font-size: 0.9rem; color: #666;">Pas encore client ?</p>
                <a href="{{ route('register') }}" style="color: var(--cube-black); font-weight: 800; text-transform: uppercase; font-style: italic;">
                    Créer un compte maintenant
                </a>
            </div>

        </form>
    </main>
</div>
@endsection