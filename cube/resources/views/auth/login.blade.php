@extends('layouts.app')

@section('content')
{{-- La classe .guest-layout va gérer le centrage --}}
<div class="guest-layout">
    
    {{-- La classe .auth-card gère la boîte blanche --}}
    <main class="auth-card">
        
        <h1 class="auth-title">CONNEXION</h1>

        <form method="POST" action="{{ route('login') }}" class="cube-form">
            @csrf

            {{-- Erreurs --}}
            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li class="text-danger">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- 1. E-MAIL --}}
            <div class="form-row single-col">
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
            <div class="form-col mb-2">
                <label for="password">Mot de passe</label>
                <input type="password" 
                       name="password" 
                       required>
            </div>

            {{-- 3. OPTIONS --}}
            <div class="auth-options">
                <div class="checkbox-group clean">
                    <label>
                        <input type="checkbox" name="remember">
                        <span>Se souvenir de moi</span>
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="link-forgot">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            {{-- 4. BOUTON --}}
            <button type="submit" class="btn-primary btn-full">
                ACCÉDER À MON COMPTE
            </button>

            {{-- 5. FOOTER --}}
            <div class="auth-footer">
                <p>Pas encore client ?</p>
                <a href="{{ route('register') }}" class="link-register">
                    Créer un compte maintenant
                </a>
            </div>

        </form>
    </main>
</div>
@endsection