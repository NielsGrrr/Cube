@extends('layouts.app')

@section('content')
    <div class="guest-layout">

        <main class="auth-card">

            <h1 class="auth-title">CONNEXION</h1>

            <form method="POST" action="{{ route('login') }}" class="cube-form">
                @csrf

                @if ($errors->any())
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li class="text-danger">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-row single-col">
                    <div class="form-col">
                        <label for="email">E-mail</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="highlight-input"
                            placeholder="Votre e-mail" required autofocus>
                    </div>
                </div>

                <div class="form-col mb-2">
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password" placeholder="Votre mot de passe" required>
                </div>

                <div class="auth-options">
                    <div class="checkbox-group clean">
                        <label>
                            <input type="checkbox" name="remember">
                            <span>Se souvenir de moi</span> <x-infobulle
                                tooltip="Votre session restera active même après la fermeture du navigateur" />
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="link-forgot">
                            Mot de passe oublié ?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-primary btn-full">
                    ACCÉDER À MON COMPTE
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
                    <p>Pas encore client ?</p>
                    <a href="{{ route('register') }}" class="link-register">
                        Créer un compte maintenant
                    </a>
                </div>

            </form>
        </main>
    </div>
@endsection