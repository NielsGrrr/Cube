@extends('layouts.app')

@section('content')
<div class="guest-layout">
    
    <main class="auth-card">
        
        <h1 class="auth-title">NOUVEAU MOT DE PASSE</h1>

        <form method="POST" action="{{ route('password.store') }}" class="cube-form">
            @csrf

            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <input type="hidden" name="email" value="{{ request()->email }}">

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
                    <label for="password">Nouveau mot de passe</label>
                    <input type="password" 
                           id="password"
                           name="password" 
                           class="highlight-input" 
                           required autofocus autocomplete="new-password">
                </div>
            </div>

            <div class="form-row single-col mt-4">
                <div class="form-col">
                    <label for="password_confirmation">Confirmer le mot de passe</label>
                    <input type="password" 
                           id="password_confirmation"
                           name="password_confirmation" 
                           class="highlight-input" 
                           required autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="btn-primary btn-full mt-4">
                ENREGISTRER LE NOUVEAU MOT DE PASSE
            </button>

        </form>
    </main>
</div>
@endsection