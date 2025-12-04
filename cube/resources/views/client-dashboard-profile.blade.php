@extends('layouts.dashboard')

@section('dashboard-content')
<h2>Mes informations personnelles</h2>
<form method="post" action="{{ url("/client/".$client->idclient."/update") }}">
        @csrf
        <section class="radio-group">
        @error('civilite')
            <p>{{ $message }}</p>
        @enderror
        @foreach($civilites as $civ)
        <label for="{{ $civ->nomcivilite }}">
        <input type="radio" 
               name="civilite" 
               id="{{ $civ->nomcivilite }}" 
               value="{{ $civ->idcivilite }}" 
               {{ (old('civilite', $client->idcivilite) == $civ->idcivilite) ? 'checked' : '' }}>
        
       <span>{{ $civ->nomcivilite }}</span>
        </label>
    @endforeach
    </section>
    <br>
    <section class="form-row">
       <section class="form-col">
              <label for="prenom">Prénom *</label>

              @error('prenom')
              <p>{{ $message }}</p>
              @enderror

              <input type="text" name="prenom" 
                     value="{{ old('prenom', $client->prenomclient) }}" required/>
       </section>
       <section class="form-col">
              
              <label for="nom">Nom *</label>
              
              @error('nom')
              <p>{{ $message }}</p>
              @enderror

              <input type="text" name="nom" 
                     value="{{ old('nom', $client->nomclient) }}" required>
       </section>
    </section>
    <section class="form-row">
        <section class="form-col">
        <label for="email">E-mail *</label>

        @error('email')
            <p>{{ $message }}</p>
        @enderror
        
        <input type="email" name="email" 
               value="{{ old('email', $client->email) }}" required/>
    </section>
    <section class="form-col">
        
        <label for="password">Nouveau mot de passe (laisser vide si inchangé)</label>

        @error('motdepasse')
            <p>{{ $message }}</p>
        @enderror
        
        <input type="password" name="motdepasse"/>
    </section>
    </section>
    <section class="form-col" id="datenaissance">
        
        <label for="datenaissance">Date de naissance</label>

        @error('datenaissance')
            <p>{{ $message }}</p>
        @enderror
        
        <input type="date" name="datenaissance" 
               value="{{ old('datenaissance', $client->datenaissance) }}">
    </section>
    <section class="checkbox-group">
    @error('newsletter')
        <p class="text-danger">{{ $message }}</p>
    @enderror

    {{-- L'input est DANS le label pour profiter du flexbox --}}
    <label for="newsletter">
        <input type="checkbox" 
               name="newsletter" 
               id="newsletter"
               {{ (old('newsletter', $client->newsletter)) ? 'checked' : '' }}>
        
        <span>Recevoir la newsletter</span>
       </label>
    </section>
    <button type="submit">Mettre à jour mon profil</button>

    {{ $errors }}
</form>
@endsection
