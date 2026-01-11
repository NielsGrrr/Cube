{{-- resources/views/commande-livraison-revendeur.blade.php --}}

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    #map { 
        height: 400px; 
        width: 100%; 
        border-radius: 12px; 
        border: 1px solid #ccc;
        margin-bottom: 20px;
        z-index: 1;
    }

    .revendeur-item {
        transition: all 0.3s ease;
        border: 1px solid #ddd;
        padding: 15px;
        border-radius: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: white;
        margin-bottom: 10px;
    }

    /* Sécurité : On force l'affichage initial en flex */
    .revendeur-item[style*="display: none"] {
        display: none !important;
    }

    .btn-select { background: #22c55e; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; }
    .btn-reset { background: #64748b; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; margin-bottom: 15px; }
</style>

<div class="container" style="max-width: 900px; margin: 0 auto; padding: 20px;">
    <h1>Choisissez votre point de retrait</h1>
    <p>Cliquez sur un point sur la carte pour voir les détails du magasin.</p>

    <div id="map"></div>

    <button id="show-all" class="btn-reset" style="display: none;">
        ← Afficher tous les magasins
    </button>

    <div id="liste-revendeurs">
        @forelse($revendeurs as $revendeur)
            {{-- Sécurité : on ajoute un data-attribute pour le ciblage JS --}}
            <div class="revendeur-item" 
                 id="item-{{ trim($revendeur->idnommagasin) }}" 
                 data-id="{{ trim($revendeur->idnommagasin) }}">
                <div>
                    <strong style="font-size: 1.2em;">{{ $revendeur->nommagasin }}</strong><br>
                    <span style="color: #666;">Coordonnées : {{ $revendeur->latitude }}, {{ $revendeur->longitude }}</span>
                </div>

                <form method="POST">
                    @csrf
                    <input type="hidden" name="reseller_id" value="{{ $revendeur->idnommagasin }}">
                    <button type="submit" class="btn-select">Choisir ce magasin</button>
                </form>
            </div>
        @empty
            <p>Aucun revendeur disponible pour le moment.</p>
        @endforelse
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var map = L.map('map').setView([46.603354, 1.888334], 5);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        // On s'assure que les données sont bien chargées
        var revendeurs = @json($revendeurs);
        var markers = [];

        revendeurs.forEach(function(r) {
            // Conversion forcée de l'ID en string pour éviter les bugs de comparaison
            var rId = String(r.idnommagasin).trim();

            if(r.latitude && r.longitude) {
                var marker = L.marker([r.latitude, r.longitude]).addTo(map);
                
                marker.on('click', function() {
                    filtrerListe(rId);
                    map.setView([r.latitude, r.longitude], 14);
                });

                markers.push(marker);
            }
        });

        if (markers.length > 0) {
            var group = new L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.1));
        }

        function filtrerListe(idSelectionne) {
            var items = document.querySelectorAll('.revendeur-item');
            var found = false;

            items.forEach(function(item) {
                // On compare l'attribut data-id pour être plus robuste que l'ID HTML
                if (item.getAttribute('data-id') === String(idSelectionne)) {
                    item.style.setProperty('display', 'flex', 'important');
                    item.style.border = '2px solid #22c55e';
                    item.style.backgroundColor = '#f0fdf4';
                    found = true;
                } else {
                    item.style.setProperty('display', 'none', 'important');
                }
            });

            if (!found) {
                console.error("Magasin non trouvé dans la liste pour l'ID:", idSelectionne);
                // Si rien n'est trouvé, on réaffiche tout pour ne pas bloquer l'utilisateur
                items.forEach(i => i.style.setProperty('display', 'flex', 'important'));
            }

            document.getElementById('show-all').style.display = 'block';
        }

        document.getElementById('show-all').addEventListener('click', function() {
            document.querySelectorAll('.revendeur-item').forEach(function(item) {
                item.style.setProperty('display', 'flex', 'important');
                item.style.border = '1px solid #ddd';
                item.style.backgroundColor = 'white';
            });
            this.style.display = 'none';
            if (markers.length > 0) {
                map.fitBounds(new L.featureGroup(markers).getBounds());
            }
        });
    });
</script>