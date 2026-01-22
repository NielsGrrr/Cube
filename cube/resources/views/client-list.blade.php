<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
    <h2 style="margin: 0;">Les clients</h2>

    {{-- LE FORMULAIRE AVEC DATE --}}
    <form action="{{ url('/admin/rgpd/run') }}" method="POST" style="margin: 0; display: flex; align-items: flex-end; gap: 10px;">
        @csrf
        
        {{-- Champ Date --}}
        <div style="text-align: left;">
            <label style="display: block; font-size: 0.8em; color: #666; margin-bottom: 2px;">Anonymiser avant le :</label>
            <input type="date" 
                   name="date_limite" 
                   {{-- Par défaut : date d'il y a 3 ans --}}
                   value="{{ \Carbon\Carbon::now()->subYears(3)->format('Y-m-d') }}" 
                   required
                   style="padding: 8px; border: 1px solid #ccc; border-radius: 5px;">
        </div>

        {{-- Bouton --}}
        <button type="submit" 
                onclick="return confirm('ATTENTION : Vous allez anonymiser définitivement les clients inactifs avant la date sélectionnée. Cette action est irréversible. Confirmer ?');"
                style="background-color: #dc3545; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-weight: bold; height: 38px;">
            Lancer l'anonymisation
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
           {{ $client->nomclient }} {{ $client->prenomclient }}
           
           {{-- Affichage du statut anonyme --}}
           @if(str_contains($client->email, '@deleted.com'))
               <span style="color: #dc3545; font-weight: bold; font-size: 0.8em; margin-left: 10px; background: #ffeaea; padding: 2px 5px; border-radius: 4px;">
                   Anonymisé
               </span>
           @else
               {{-- Optionnel : Afficher la date pour aider l'admin à choisir --}}
               <span style="color: #666; font-size: 0.8em; margin-left: 10px;">
                   (Dernière activité : {{ $client->datederniereactivite ?? 'Jamais' }})
               </span>
           @endif
       </li>
  @endforeach
</ul>