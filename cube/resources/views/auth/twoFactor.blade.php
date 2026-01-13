@extends('layouts.app')

@section('content')
<div style="max-width: 400px; margin: 50px auto; padding: 30px; background: white; border: 1px solid #ddd; text-align: center;">
    <h2 style="margin-bottom: 20px;">Vérification SMS</h2>
    <p>Un code a été envoyé au numéro associé à votre compte.</p>

    @if(session('status'))
        <div style="color: green; margin-bottom: 10px;">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('2fa.store') }}">
        @csrf
        <input type="text" name="two_factor_code" placeholder="123456" 
               style="font-size: 1.5rem; padding: 10px; width: 100%; text-align: center; letter-spacing: 5px; margin-bottom: 20px;" required autofocus>
        
        @error('two_factor_code')
            <div style="color: red; margin-bottom: 15px;">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn-primary" style="width: 100%; padding: 12px;">Vérifier</button>
    </form>
    
    <form method="POST" action="{{ route('2fa.resend') }}" style="margin-top: 15px;">
        @csrf
        <button type="submit" style="background: none; border: none; color: #666; text-decoration: underline; cursor: pointer;">Renvoyer le code</button>
    </form>
</div>
@endsection