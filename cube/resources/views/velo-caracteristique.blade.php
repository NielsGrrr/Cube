<h2 id="titrePartieCara" class="titreficheTechnique">FICHE TECHNIQUE</h2>
<div class="caracteristiques">
    @foreach($caracteristiques->article->estcaracterisepar->groupBy('caracteristique.typecaracteristique.nomtypecaracteristique') as $typeNom => $items)
        <div class="type-section">
            <h2 class="type-title">{{ strtoupper($typeNom) }}</h2>
            
            <table class="caracteristiques-table">
                @foreach($items as $item)
                    @if (!($item->caracteristique->nomcaracteristique == "En résumé"))
                        <tr>
                            <td class="caracteristique-nom">
                                {{ $item->caracteristique->nomcaracteristique }}
                            </td>
                            <td class="caracteristique-valeur">
                                {{ $item->valeurcaracterisque }}
                            </td>
                        </tr>
                    @endif
                @endforeach
            </table>
        </div>
    @endforeach
</div>

@if(isset($velo->corresponda) && $velo->corresponda->isNotEmpty())
    @php
        $relations = $velo->corresponda;
        $colonnesTailles = $relations->groupBy('idtaille')->sortBy(function($groupe) {
            return $groupe->first()->idtaille;
        });
        $nomPieces = $relations->map(function($item) {
            return $item->geometrie ? $item->geometrie->nompiece : null;
        })->filter()->unique()->values();
    @endphp

    @if($nomPieces->isNotEmpty())
        <h2 id="titrePartieGeo" class="titreficheTechnique">GÉOMÉTRIE</h2>

        <div class="geometrieContainer">
            <div class="tableResponsive">
                <table class="tableGeo">
                    <thead>
                        <tr>
                            <th class="geoLabelCol"></th>
                            @foreach($colonnesTailles as $groupe)
                                <th>{{ $groupe->first()->taille->libelletaille }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($nomPieces as $piece)
                            <tr>
                                <td class="geoLabel">{{ $piece }}</td>
                                @foreach($colonnesTailles as $groupe)
                                    @php
                                        $match = $groupe->first(function($item) use ($piece) {
                                            return $item->geometrie && $item->geometrie->nompiece === $piece;
                                        });
                                    @endphp
                                
                                <td>
                                    {{ $match ? (float)$match->geometrie->taillepiece : '-' }}
                                </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endif

<h2 id="titrePartieDesc" class="titreficheTechnique">DESCRIPTION</h2>
<p id="desc">
    {{$velo->description}}
</p>
<h2 id="titrePartieResume" class="titreficheTechnique">EN RESUME</h2>
<p id="resume">

    {{$velo->resume}}

</p>