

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
<h2 id="titrePartieDesc" class="titreficheTechnique">DESCRIPTION</h2>
<p id="desc">
    {{$velo->description}}
</p>
<h2 id="titrePartieResume" class="titreficheTechnique">EN RESUME</h2>
<p id="resume">
    @foreach($caracteristiques->article->estcaracterisepar->groupBy('caracteristique.typecaracteristique.nomtypecaracteristique') as $typeNom => $items)
            @foreach($items as $item)
                @if ($item->caracteristique->nomcaracteristique == "En résumé")
                    {{ $item->valeurcaracterisque }}
                @endif
            @endforeach
    @endforeach
</p>