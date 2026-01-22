@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="{{asset('css/styleLivraisonRevendeur.css')}}">

    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 20px;">
        <h1>Choisissez votre point de retrait</h1>

        <button id="show-all" class="btn-reset" style="display: none;">
            ← Afficher tous les magasins
        </button>

        <div class="delivery-layout">
            <div class="search-container" style="margin-bottom: 20px;">
                <input type="text" id="searchVille" placeholder="Rechercher par ville (ex: Paris...)"
                    style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
            </div>

            <div id="map"></div>

            <div id="liste-revendeurs">
                @forelse($revendeurs as $revendeur)
                    <div class="revendeur-item" id="item-{{ trim($revendeur->idnommagasin) }}"
                        data-id="{{ trim($revendeur->idnommagasin) }}">
                        <div>
                            <strong>{{ $revendeur->nommagasin }}</strong><br>
                            {{ $revendeur->ville }}
                        </div>

                        <form method="POST" action="{{ route('commande.revendeur') }}">
                            @csrf
                            <input type="hidden" name="idRevendeur" value="{{ $revendeur->idnommagasin }}">
                            <button type="submit" class="btn-select">Choisir ce magasin</button>
                        </form>
                    </div>
                @empty
                    <p>Aucun revendeur.</p>
                @endforelse
            </div>

        </div>
        <div style="margin-top: 30px;">
            <a href="{{ route('commande.adresse') }}">← Retour au choix du mode de livraison</a>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var map = L.map('map').setView([46.603354, 1.888334], 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

            var revendeurs = @json($revendeurs);
            // On utilise un objet pour stocker les marqueurs par ID
            var markersById = {};
            var allMarkersGroup = [];

            revendeurs.forEach(function (revendeur) {
                var rId = String(revendeur.idnommagasin).trim();

                if (revendeur.latitude && revendeur.longitude) {
                    var marker = L.marker([revendeur.latitude, revendeur.longitude]).addTo(map);

                    marker.on('click', function () {
                        filtrerListe(rId);
                        map.setView([revendeur.latitude, revendeur.longitude], 14);
                    });

                    // On stocke le marqueur
                    markersById[rId] = marker;
                    allMarkersGroup.push(marker);
                }
            });

            if (allMarkersGroup.length > 0) {
                var group = new L.featureGroup(allMarkersGroup);
                map.fitBounds(group.getBounds().pad(0.1));
            }

            // --- LOGIQUE DE RECHERCHE PAR VILLE ---
            document.getElementById('searchVille').addEventListener('keyup', function () {
                let filter = this.value.toLowerCase();
                let items = document.querySelectorAll('.revendeur-item');
                let visibleMarkers = [];

                items.forEach(function (item) {
                    let rId = item.getAttribute('data-id');
                    let text = item.textContent || item.innerText;
                    let marker = markersById[rId];

                    if (text.toLowerCase().indexOf(filter) > -1) {
                        item.style.setProperty('display', 'flex', 'important');
                        // Afficher le marqueur s'il existe
                        if (marker) {
                            marker.addTo(map);
                            visibleMarkers.push(marker);
                        }
                    } else {
                        item.style.setProperty('display', 'none', 'important');
                        // Retirer le marqueur de la carte
                        if (marker) {
                            map.removeLayer(marker);
                        }
                    }
                });

                // Optionnel : Ajuster le zoom pour montrer uniquement les pins restants
                if (visibleMarkers.length > 0 && filter !== "") {
                    var searchGroup = new L.featureGroup(visibleMarkers);
                    map.fitBounds(searchGroup.getBounds().pad(0.5));
                } else if (filter === "") {
                    map.fitBounds(new L.featureGroup(allMarkersGroup).getBounds().pad(0.1));
                }
            });

            // --- FONCTION FILTRER (clic sur marqueur) ---
            function filtrerListe(idSelectionne) {
                var items = document.querySelectorAll('.revendeur-item');
                items.forEach(function (item) {
                    let rId = item.getAttribute('data-id');
                    if (rId === String(idSelectionne)) {
                        item.style.setProperty('display', 'flex', 'important');
                        item.style.border = '2px solid #22c55e';
                        item.style.backgroundColor = '#f0fdf4';
                    } else {
                        item.style.setProperty('display', 'none', 'important');
                        // On cache aussi les autres pins sur la carte
                        if (markersById[rId]) map.removeLayer(markersById[rId]);
                    }
                });
                document.getElementById('show-all').style.display = 'block';
            }

            // --- BOUTON TOUT AFFICHER ---
            document.getElementById('show-all').addEventListener('click', function () {
                document.querySelectorAll('.revendeur-item').forEach(function (item) {
                    item.style.setProperty('display', 'flex', 'important');
                    item.style.border = '1px solid #ddd';
                    item.style.backgroundColor = 'white';
                });

                // Réafficher tous les marqueurs
                for (let id in markersById) {
                    markersById[id].addTo(map);
                }

                this.style.display = 'none';
                document.getElementById('searchVille').value = ""; // Reset recherche
                map.fitBounds(new L.featureGroup(allMarkersGroup).getBounds().pad(0.1));
            });
        });
    </script>
@endsection