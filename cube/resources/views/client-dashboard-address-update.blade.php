@extends('layouts.dashboard')

@section('dashboard-content')
    <h1>MODIFIER L'ADRESSE</h1>

    <div class="cube-form">
        {{-- L'URL pointe vers la méthode update du contrôleur --}}
        <form method="post" action="{{ url('mon-compte/adresses/update/'.$adresse->idadresse) }}">
            @csrf
            
            {{-- 1. BARRE DE RECHERCHE (Pour changer l'adresse complètement) --}}
            <div class="search-container" style="position: relative; margin-bottom: 2rem;">
                <label for="search" style="color: var(--cube-red); font-weight: 800;">Modifier l'adresse (Recherche auto)</label>
                
                <input type="text" 
                       id="search" 
                       placeholder="Tapez pour modifier..." 
                       autocomplete="off"
                       style="font-weight: bold; border: 2px solid #ddd; padding: 15px;">

                <ul id="suggestions" style="display: none; position: absolute; width: 100%; z-index: 50; background: white; border: 2px solid var(--cube-black); list-style: none; padding: 0; margin-top: 0; max-height: 200px; overflow-y: auto;">
                </ul>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 2rem 0;">

            {{-- 2. CHAMPS (Pré-remplis avec les données de $adresse) --}}
            
            <div class="form-row">
                <div class="form-col">
                    <label>Rue *</label>
                    {{-- On utilise old() s'il y a une erreur, sinon la valeur de la BDD --}}
                    <input type="text" name="rue" id="rue" value="{{ old('rue', $adresse->rue) }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label>Ville *</label>
                    <input type="text" name="ville" id="ville" value="{{ old('ville', $adresse->ville) }}" required>
                </div>
                <div class="form-col">
                    <label>Code Postal *</label>
                    <input type="text" name="codepostal" id="codepostal" value="{{ old('codepostal', $adresse->codepostal) }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label>Pays *</label>
                    <input type="text" name="pays" id="pays" value="{{ old('pays', $adresse->pays) }}" required>
                </div>
                <div class="form-col"></div>
            </div>

            <button type="submit" class="btn-primary">METTRE À JOUR</button>
        </form>
    </div>

    {{-- 3. SCRIPT JS (Identique à l'ajout, copié-collé) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            const searchInput = document.getElementById('search');
            const suggestionsList = document.getElementById('suggestions');
            const rueInput = document.getElementById('rue');
            const villeInput = document.getElementById('ville');
            const cpInput = document.getElementById('codepostal');
            const paysInput = document.getElementById('pays');
            let timeout = null;

            searchInput.addEventListener('input', function () {
                const query = this.value;

                if (query.length < 3) {
                    suggestionsList.style.display = 'none';
                    return;
                }

                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    fetch(`https://api-adresse.data.gouv.fr/search/?q=${encodeURIComponent(query)}&limit=5`)
                        .then(response => response.json())
                        .then(data => {
                            suggestionsList.innerHTML = '';

                            if (data.features.length > 0) {
                                suggestionsList.style.display = 'block';
                                
                                data.features.forEach(feature => {
                                    const li = document.createElement('li');
                                    li.style.padding = '10px 15px';
                                    li.style.cursor = 'pointer';
                                    li.style.borderBottom = '1px solid #eee';
                                    li.textContent = feature.properties.label;

                                    li.addEventListener('mouseenter', () => {
                                        li.style.backgroundColor = '#e30613';
                                        li.style.color = 'white';
                                    });
                                    li.addEventListener('mouseleave', () => {
                                        li.style.backgroundColor = 'white';
                                        li.style.color = 'black';
                                    });

                                    li.addEventListener('click', () => {
                                        rueInput.value = feature.properties.name;
                                        villeInput.value = feature.properties.city;
                                        cpInput.value = feature.properties.postcode;
                                        paysInput.value = "France";
                                        
                                        searchInput.value = feature.properties.label;
                                        suggestionsList.style.display = 'none';
                                    });

                                    suggestionsList.appendChild(li);
                                });
                            } else {
                                suggestionsList.style.display = 'none';
                            }
                        })
                        .catch(err => console.error(err));
                }, 300);
            });

            document.addEventListener('click', function(e) {
                if (e.target !== searchInput && e.target !== suggestionsList) {
                    suggestionsList.style.display = 'none';
                }
            });
        });
    </script>
@endsection