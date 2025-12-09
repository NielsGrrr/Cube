@extends('layouts.dashboard')

@section('dashboard-content')
    <h1>AJOUTER UNE ADRESSE</h1>

    <div class="cube-form">
        <form method="post" action="{{ url('mon-compte/adresses/save') }}">
            @csrf

            {{-- 1. BARRE DE RECHERCHE AUTOCOMPLETE --}}
            <div class="search-container" style="position: relative; margin-bottom: 2rem;">
                <label for="search" style="color: var(--cube-red); font-weight: 800;">Rechercher une adresse (Automatique)</label>
                
                <input type="text" 
                       id="search" 
                       placeholder="Commencez à taper votre adresse..." 
                       autocomplete="off"
                       style="font-weight: bold; border: 2px solid #ddd; padding: 15px;">

                {{-- Liste des suggestions (Cachée par défaut) --}}
                <ul id="suggestions" style="display: none; position: absolute; width: 100%; z-index: 50; background: white; border: 2px solid var(--cube-black); list-style: none; padding: 0; margin-top: 0; max-height: 200px; overflow-y: auto;">
                    {{-- Le JS va remplir ça --}}
                </ul>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 2rem 0;">

            {{-- 2. CHAMPS DU FORMULAIRE --}}
            {{-- J'ai ajouté les ID="..." pour que le JS puisse les trouver --}}
            
            <div class="form-row">
                <div class="form-col">
                    <label>Rue *</label>
                    <input type="text" name="rue" id="rue" value="{{ old('rue') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label>Ville *</label>
                    <input type="text" name="ville" id="ville" value="{{ old('ville') }}" required>
                </div>
                <div class="form-col">
                    <label>Code Postal *</label>
                    <input type="text" name="codepostal" id="codepostal" value="{{ old('codepostal') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label>Pays *</label>
                    <input type="text" name="pays" id="pays" value="{{ old('pays', 'France') }}" required>
                </div>
                <div class="form-col"></div>
            </div>

            <button type="submit" class="btn-primary">ENREGISTRER L'ADRESSE</button>
        </form>
    </div>

    {{-- 3. LE SCRIPT JAVASCRIPT (Directement ici pour éviter les bugs de build) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            // Éléments du DOM
            const searchInput = document.getElementById('search');
            const suggestionsList = document.getElementById('suggestions');
            const rueInput = document.getElementById('rue');
            const villeInput = document.getElementById('ville');
            const cpInput = document.getElementById('codepostal');
            const paysInput = document.getElementById('pays');
            let timeout = null;

            // Fonction pour chercher l'adresse (API Gouv)
            searchInput.addEventListener('input', function () {
                const query = this.value;

                // Si moins de 3 lettres, on cache
                if (query.length < 3) {
                    suggestionsList.style.display = 'none';
                    return;
                }

                // Debounce (Anti-spam API)
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    fetch(`https://api-adresse.data.gouv.fr/search/?q=${encodeURIComponent(query)}&limit=5`)
                        .then(response => response.json())
                        .then(data => {
                            suggestionsList.innerHTML = ''; // Vide la liste

                            if (data.features.length > 0) {
                                suggestionsList.style.display = 'block';
                                
                                data.features.forEach(feature => {
                                    const li = document.createElement('li');
                                    li.style.padding = '10px 15px';
                                    li.style.cursor = 'pointer';
                                    li.style.borderBottom = '1px solid #eee';
                                    li.textContent = feature.properties.label;

                                    // Effet survol
                                    li.addEventListener('mouseenter', () => {
                                        li.style.backgroundColor = '#e30613';
                                        li.style.color = 'white';
                                    });
                                    li.addEventListener('mouseleave', () => {
                                        li.style.backgroundColor = 'white';
                                        li.style.color = 'black';
                                    });

                                    // Clic sur une adresse
                                    li.addEventListener('click', () => {
                                        // Remplissage
                                        rueInput.value = feature.properties.name;
                                        villeInput.value = feature.properties.city;
                                        cpInput.value = feature.properties.postcode;
                                        paysInput.value = "France";
                                        
                                        // Mise à jour visuelle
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
                }, 300); // Délai de 300ms
            });

            // Fermer si on clique ailleurs
            document.addEventListener('click', function(e) {
                if (e.target !== searchInput && e.target !== suggestionsList) {
                    suggestionsList.style.display = 'none';
                }
            });
        });
    </script>
@endsection