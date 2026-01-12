<!-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cube Cookie Modal</title>
</head>
<body>

    <div class="cookie-container">
        <div class="cookie-image">
            <img src="https://images.unsplash.com/photo-1541625602330-2277a4c46182?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Cyclistes en montagne">
        </div>

        <div class="cookie-content">
            
            <div class="logo-area">
                <h2 class="logo-text">◼ CUBE</h2>
            </div>

            <a href="#" class="refuse-link">Continuer sans accepter &rarr;</a>

            <div class="scrollable-text">
                <p>
                    Avec votre accord, nous et <a href="#">nos 9 partenaires</a> utilisons des cookies ou technologies similaires pour stocker, consulter et traiter des données personnelles telles que votre visite sur ce site internet, les adresses IP et les identifiants de cookie. Certains partenaires ne demandent pas votre consentement pour traiter vos données et se fondent sur leur intérêt commercial légitime. À tout moment, vous pouvez retirer votre consentement ou vous opposer au traitement des données fondé sur l'intérêt légitime en cliquant sur « En savoir plus » ou en allant dans notre politique de confidentialité sur ce site internet.
                </p>
                <p>
                    <strong>Vos données personnelles sont traitées pour les finalités suivantes:</strong><br>
                    Comprendre les publics par le biais de statistiques ou de combinaisons de données provenant de différentes sources, Créer des profils de contenus personnalisés, Créer des profils pour la publicité personnalisée, Développer et améliorer les services, Mesurer la performance des contenus, Mesurer la performance des publicités, Nécessaires, Stocker et/ou accéder à des informations sur un appareil, Utiliser des données limitées pour sélectionner la publicité, Utiliser des profils pour sélectionner des contenus personnalisés, Utiliser des profils pour sélectionner des publicités personnalisées.
                </p>
            </div>

            <div class="button-group">
                <button class="btn btn-secondary">
                    <span>EN SAVOIR PLUS &rarr;</span>
                </button>
                <button class="btn btn-primary">
                    <span>ACCEPTER & FERMER</span>
                </button>
            </div>

        </div>
    </div>

</body>


<style>
    /* Reset basique */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Arial', sans-serif; /* Police standard proche de l'image */
}

body {
    background-color: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

/* Conteneur principal */
.cookie-container {
    display: flex;
    background-color: white;
    width: 1000px;
    max-width: 100%;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    overflow: hidden; /* Pour que l'image ne dépasse pas des bords arrondis éventuels */
}

/* Partie Gauche : Image */
.cookie-image {
    width: 45%;
    position: relative;
}

.cookie-image img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Remplit tout l'espace sans déformer */
    display: block;
}

/* Partie Droite : Contenu */
.cookie-content {
    width: 55%;
    padding: 40px 50px;
    display: flex;
    flex-direction: column;
}

/* Logo */
.logo-area {
    text-align: center;
    margin-bottom: 10px;
}

.logo-text {
    font-size: 2rem;
    font-weight: 900;
    letter-spacing: 2px;
    font-style: italic; /* Style rapide pour imiter le logo Cube */
}

/* Lien "Continuer sans accepter" */
.refuse-link {
    text-align: center;
    color: #333;
    text-decoration: none;
    font-size: 0.85rem;
    margin-bottom: 25px;
    transition: color 0.2s;
}

.refuse-link:hover {
    text-decoration: underline;
}

/* Textes */
.scrollable-text p {
    font-size: 0.85rem;
    color: #4a4a4a;
    line-height: 1.5;
    margin-bottom: 15px;
    text-align: justify;
}

.scrollable-text a {
    color: #0099cc; /* Bleu clair */
    text-decoration: none;
    border-bottom: 1px solid #0099cc;
}

.scrollable-text strong {
    color: #222;
    font-weight: bold;
}

/* Zone des boutons */
.button-group {
    display: flex;
    justify-content: space-between;
    margin-top: auto; /* Pousse les boutons vers le bas si le conteneur a une hauteur fixe */
    gap: 15px;
    padding-top: 20px;
}

/* Style général des boutons */
.btn {
    border: none;
    padding: 15px 25px;
    font-size: 0.9rem;
    font-weight: 800;
    font-style: italic;
    cursor: pointer;
    flex: 1; /* Les boutons prennent la même largeur */
    
    /* L'astuce pour la forme en parallélogramme */
    transform: skewX(-20deg); 
    transition: filter 0.2s;
}

.btn:hover {
    filter: brightness(95%);
}

/* IMPORTANT : Redresser le texte à l'intérieur du bouton penché */
.btn span {
    display: block;
    transform: skewX(20deg);
}

/* Bouton Gris */
.btn-secondary {
    background-color: #eee;
    color: #000;
}

/* Bouton Bleu (Cyan) */
.btn-primary {
    background-color: #00a0d6; /* Couleur approximative du logo Cube */
    color: white;
}

/* --- Responsive Mobile --- */
@media (max-width: 768px) {
    .cookie-container {
        flex-direction: column;
        width: 100%;
    }

    .cookie-image {
        width: 100%;
        height: 200px;
    }

    .cookie-content {
        width: 100%;
        padding: 20px;
    }

    .button-group {
        flex-direction: column;
    }
    
    /* Sur mobile, on enlève souvent l'effet skew car ça prend trop de place */
    .btn, .btn span {
        transform: none;
    }
}
</style>
</html> -->