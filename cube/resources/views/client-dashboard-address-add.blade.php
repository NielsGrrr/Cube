@extends('layouts.dashboard')

@section('dashboard-content')
<form method="post" action="{{ url("client/".$client->idclient."/address/save") }}">
@csrf
    <div class="search-container">
    <label for="search">Rechercher une adresse :</label>
    <input type="text" id="search" placeholder="Commencez à taper..." autocomplete="off" style="width: 100%;">
    <ul id="suggestions"></ul>
    </div>
    <label for="rue">Rue</label>
    <input type="text" name="rue" value="{{ old('rue') }}" required>
    <label for="ville">Ville</label>
    <input type="text" name="ville" value="{{ old('ville') }}" required>
    <label for="codepostal">Code Postal</label>
    <input type="text" name="codepostal" value="{{ old('codepostal') }}" required>
    <label for="pays">Pays</label>
    <input type="text" name="pays" value="{{ old('pays') }}" required>
    <button type="submit">Ajouter l'adresse</button>

    {{ $errors }}
</form>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Sélection des éléments du DOM
        const searchInput = document.getElementById('search');
        const suggestionsList = document.getElementById('suggestions');
        
        // Sélection des champs du formulaire par leur attribut 'name'
        const rueInput = document.querySelector('input[name="rue"]');
        const villeInput = document.querySelector('input[name="ville"]');
        const cpInput = document.querySelector('input[name="codepostal"]');
        const paysInput = document.querySelector('input[name="pays"]');

        let timeout = null;

        // 2. Écouteur d'événement sur la saisie
        searchInput.addEventListener('input', function() {
            const query = this.value;
            
            // On efface les suggestions si le champ est vide
            if (query.length < 3) {
                suggestionsList.style.display = 'none';
                return;
            }

            // Anti-rebond (Debounce) : on attend 300ms après la dernière frappe pour éviter de spammer l'API
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                fetchAdresses(query);
            }, 300);
        });

        // 3. Fonction pour appeler l'API
        function fetchAdresses(query) {
            // URL de l'API data.gouv.fr
            fetch(`https://api-adresse.data.gouv.fr/search/?q=${encodeURIComponent(query)}&limit=5`)
                .then(response => response.json())
                .then(data => {
                    suggestionsList.innerHTML = ''; // Nettoyer la liste
                    
                    if (data.features.length > 0) {
                        suggestionsList.style.display = 'block';
                        
                        data.features.forEach(feature => {
                            const li = document.createElement('li');
                            li.textContent = feature.properties.label;
                            
                            // 4. Au clic sur une suggestion
                            li.addEventListener('click', () => {
                                selectAddress(feature.properties);
                            });
                            
                            suggestionsList.appendChild(li);
                        });
                    } else {
                        suggestionsList.style.display = 'none';
                    }
                })
                .catch(error => console.error('Erreur API:', error));
        }

        // 5. Fonction pour remplir le formulaire
        function selectAddress(address) {
            // Remplissage des champs
            rueInput.value = address.name; // Ex: "8 Boulevard du Port"
            villeInput.value = address.city;
            cpInput.value = address.postcode;
            paysInput.value = "France"; // L'API ne gère que la France
            
            // Mise à jour visuelle du champ de recherche
            searchInput.value = address.label;
            
            // Cacher la liste
            suggestionsList.style.display = 'none';
        }

        // 6. Cacher la liste si on clique ailleurs sur la page
        document.addEventListener('click', function(e) {
            if (e.target !== searchInput && e.target !== suggestionsList) {
                suggestionsList.style.display = 'none';
            }
        });
    });
</script>