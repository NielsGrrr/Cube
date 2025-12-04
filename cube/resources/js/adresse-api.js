// Fichier : public/js/adresse-api.js

document.addEventListener('DOMContentLoaded', function() {
    
    // 1. On vérifie que les éléments existent sur la page
    const searchInput = document.getElementById('search');
    const suggestionsList = document.getElementById('suggestions');
    
    // Si la barre de recherche n'est pas là, on arrête le script (évite les erreurs sur d'autres pages)
    if (!searchInput) return;

    const rueInput = document.getElementById('rue');
    const villeInput = document.getElementById('ville');
    const cpInput = document.getElementById('codepostal');
    const paysInput = document.getElementById('pays');

    // 2. Écouteur d'événement
    searchInput.addEventListener('input', async function() {
        const query = this.value;

        if (query.length < 3) {
            suggestionsList.style.display = 'none';
            return;
        }

        const url = `https://api-adresse.data.gouv.fr/search/?q=${query}&limit=5`;
        
        try {
            const response = await fetch(url);
            const data = await response.json();

            suggestionsList.innerHTML = '';

            if (data.features.length > 0) {
                suggestionsList.style.display = 'block';
                
                data.features.forEach(feature => {
                    const li = document.createElement('li');
                    li.innerText = feature.properties.label;

                    li.addEventListener('click', () => {
                        // Remplissage des champs
                        if(rueInput) rueInput.value = feature.properties.name;
                        if(villeInput) villeInput.value = feature.properties.city;
                        if(cpInput) cpInput.value = feature.properties.postcode;
                        if(paysInput) paysInput.value = "France";

                        searchInput.value = feature.properties.label;
                        suggestionsList.style.display = 'none';
                    });

                    suggestionsList.appendChild(li);
                });
            } else {
                suggestionsList.style.display = 'none';
            }
        } catch (error) {
            console.error('Erreur API:', error);
        }
    });

    // Fermeture au clic extérieur
    document.addEventListener('click', (e) => {
        if (e.target !== searchInput && e.target !== suggestionsList) {
            suggestionsList.style.display = 'none';
        }
    });
});