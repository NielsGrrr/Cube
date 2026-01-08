 <!DOCTYPE html>
<html>
<head>
    <title>Filtres</title>
</head>
<body>
    <h1>Filtres</h1>

        <form action="{{ url()->current() }}" method="GET">
        {{--  Si on a des case cochées on les garde au refresh --}}
        @if(request()->has('tri'))
            <input type="hidden" name="tri" value="{{ request('tri') }}">
        @endif

        <h3>FILTRE PRIX</h3>
        <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 20px;">
            <div>
                <label for="prix_min">Min €</label>
                <input type="number" 
                       id="prix_min" 
                       name="prix_min" 
                       min="{{ $minPrix }}"
                       max="{{ $maxPrix }}"
                       value="{{ request('prix_min', $minPrix) }}"
                       style="width: 80px; padding: 5px;"
                       >
            </div>
            
            <div style="padding-top: 15px;">—</div>
            
            <div>
                <label for="prix_max">Max €</label>
                <input type="number" 
                       id="prix_max" 
                       name="prix_max" 
                       min="{{ $minPrix }}"
                       max="{{ $maxPrix }}"
                       value="{{ request('prix_max', $maxPrix) }}"
                       style="width: 80px; padding: 5px;"
                       >
            </div>
        </div>



        <hr style="margin: 20px 0;">
        
        <h3>Taille</h3>
        
        <!-- Permets de savoir ce que l'utilisateur à coché  -->
        @php
            $TailleCoches = request('taille', []);
        @endphp
        @foreach($taille as $tai)
            <div style="margin-bottom: 10px;">
                <input type="checkbox" 
                       class="filtre-taille"
                       name="taille[]"
                       id="tai-{{ $tai->idtaille }}" 
                       value="{{ $tai->idtaille }}"
                       {{ in_array($tai->idtaille, $TailleCoches) ? 'checked' : '' }}
                       onchange="this.form.submit()"
                       >
                <label for="tai-{{ $tai->idtaille }}">
                    {{ $tai->libelletaille }} ({{ $tai->nombre_taille }})
                </label>
            </div>
        @endforeach

        <hr style="margin: 20px 0;">

        <hr style="margin: 20px 0;">
        
        <h3>Matiere</h3>
        
        <!-- Permets de savoir ce que l'utilisateur à coché  -->
        @php
            $matieresCochees = request('matiere', []);
        @endphp
        @foreach($matiere as $mat)
            <div style="margin-bottom: 10px;">
                <input type="checkbox" 
                       class="filtre-matiere"
                       name="matiere[]"
                       id="mat-{{ $mat->idmatiere }}" 
                       value="{{ $mat->idmatiere }}"
                       {{ in_array($mat->idmatiere, $matieresCochees) ? 'checked' : '' }}
                       onchange="this.form.submit()"
                       >
                <label for="mat-{{ $mat->idmatiere }}">
                    {{ $mat->nommatiere }} ({{ $mat->nombre_matiere }})
                </label>
            </div>
        @endforeach

        <hr style="margin: 20px 0;">


        <hr> <h3>DISPONIBILITÉ</h3>
        
        @php
            $filtresCoches = request('dispo', []);
        @endphp

        @foreach($disponibilite as $dispo)
            @php
               $valeurDispo = $dispo->disponibiliteenligne ? '1' : '0'; 
               $label = $dispo->disponibiliteenligne ? 'Disponible' : 'Non disponible';
            @endphp
            
            <div style="margin-bottom: 5px;">
                <input 
                    type="checkbox" 
                    name="dispo[]" 
                    id="dispo-{{ $loop->index }}" 
                    value="{{ $valeurDispo }}"
                    {{ in_array($valeurDispo, $filtresCoches) ? 'checked' : '' }}     
                    onchange="this.form.submit()"
                              
                >

                <label for="dispo-{{ $loop->index }}">
                    {{ $label }} ({{ $dispo->nombre_disponibiliteenligne }})

                </label>
            </div>
        @endforeach
            <!-- On garde le bouton appliquer filtre pour les prix -->
            <button type="submit" style="margin-top: 10px;">Appliquer les filtres</button>

    </form>
</body>
</html>