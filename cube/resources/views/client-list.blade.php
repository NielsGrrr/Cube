<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Les clients</h2>

    {{-- LE BOUTON D'ANONYMISATION --}}
    <form action="{{ url('/admin/rgpd/run') }}" method="POST" style="margin: 0;">
        @csrf
        <button type="submit" 
                onclick="return confirm('ATTENTION : Vous allez anonymiser tous les clients inactifs de plus de 3 ans. Cette action est irréversible. Confirmer ?');"
                style="background-color: #dc3545; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-weight: bold;">
            Lancer l'anonymisation RGPD
        </button>
    </form>
</div>

{{-- AFFICHAGE DES MESSAGES DE SUCCÈS OU D'ERREUR --}}
@if (session('status'))
    <div style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #c3e6cb;">
        {{ session('status') }}
    </div>
@endif

@if (session('error'))
    <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #f5c6cb;">
        {{ session('error') }}
    </div>
@endif

<ul>
   @foreach ($clients as $client)
       <li>
           {{ $client->nomclient }} 
           {{-- Petit bonus : afficher si le client est anonymisé ou non --}}
           @if(str_contains($client->email, '@deleted.com'))
               <span style="color: red; font-size: 0.8em;">(Anonymisé)</span>
           @endif
       </li>
  @endforeach
</ul>