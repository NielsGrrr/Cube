@extends('layouts.app')

@section('content')
    <div class="guest-layout">

        <main class="auth-card">

            <h1 class="auth-title">RÉINITIALISER MON MOT DE PASSE</h1>

            <div class="auth-description text-sm text-gray-600 mb-4"
                style="margin-bottom: 20px; color: #666; font-size: 0.9rem;">
                {{ __('Mot de passe oublié ? Pas de problème. Indiquez-nous votre adresse e-mail et nous vous enverrons un lien de réinitialisation pour en choisir un nouveau.') }}
            </div>

            @if (session('status'))
                <div class="alert-success" style="color: green; font-weight: bold; margin-bottom: 15px;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="cube-form">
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
                        <label for="email">Adresse E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="highlight-input"
                            required autofocus>
                    </div>
                </div>

                <button type="submit" class="btn-primary btn-full mt-4">
                    {{ __('ENVOYER LE LIEN DE RÉINITIALISATION') }}
                </button>
                <div class="auth-footer">
                    <a href="{{ route('login') }}" class="link-forgot" style="font-size: 0.9rem;">
                        ← Retour à la connexion
                    </a>
                </div>

            </form>
        </main>
    </div>
@endsection