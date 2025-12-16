<link rel="stylesheet" type="text/css" href="{{asset('css/styleVeloTailleCadre.css')}}"/>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,700;0,800;0,900;1,800;1,900&display=swap" rel="stylesheet">

<div id="calculatorSection" class="calculatorContainer">
    <div class="calculatorWrapper">
        
        <div class="calculatorInputsColumn">
            <h3>TROUVEZ VOTRE TAILLE</h3>

            <div class="inputsContainer">
                <div class="inputsWrapper">
                    <label for="taille">Votre taille (cm)</label>
                    <input type="number" id="taille" placeholder="ex : 175" min="100" max="220">
                </div>

                <button onclick="calculateFrameSize()" class="calculateButton">
                    CALCULER LA DIMENSION DU CADRE
                </button>

                <p id="errorMessage">Veuillez remplir les champs correctement.</p>
            </div>
        </div>

        <div class="calculatorResultsColumn" id="resultsContainer">
            <h2>{{ $infos->nomarticle ?? 'VOTRE VÉLO' }}</h2>

            <div class="resultsBox">
                <p class="resultsLabel">Taille de cadre recommandée :</p>
                <div class="resultsValueContainer">
                    <span id="result">--</span>
                </div>

                <p class="disclaimer">
                    Veuillez prendre en compte qu’il s’agit ici uniquement d’une recommandation pour une taille de cadre adaptée. Cela ne remplace pas un conseil personnalisé et un essai chez un revendeur.
                </p>
            </div>
        </div>
    
    </div> </div>

<script>
    const availableSizes = @json($infos->tailles->pluck('libelletaille')->map(function($t) { 
        return strtoupper(trim($t)); 
    }));

    function calculateFrameSize() {
        const height = parseFloat(document.getElementById('taille').value);
        const errorMsg = document.getElementById('errorMessage');
        const resultDiv = document.getElementById('result');
        
        if(!height) {
            errorMsg.style.display = 'block';
            return;
        }

        errorMsg.style.display = 'none';

        let recommendedSize = "";

        if (height < 150) {
            recommendedSize = "Junior / XS";
        } else if (height <= 162) {
            recommendedSize = "XS";
        } else if (height <= 170) {
            recommendedSize = "S";
        } else if (height <= 178) {
            recommendedSize = "M";
        } else if (height <= 186) {
            recommendedSize = "L";
        } else if (height <= 197) {
            recommendedSize = "XL";
        } else {
            recommendedSize = "XXL";
        }

        if (availableSizes.includes(recommendedSize)) {
            // CAS 1 : La taille existe
            resultDiv.innerText = recommendedSize;
            resultDiv.style.fontSize = "70px"; // On remet la grosse police
            resultDiv.style.color = "#333";
            resultDiv.style.fontWeight = "900";
        } else {
            // CAS 2 : La taille n'existe pas pour ce vélo
            resultDiv.innerText = "Aucune dimension correspondante n'a malheureusement été trouvée.";
            
            // Ajustement du style pour que le long message soit lisible
            resultDiv.style.fontSize = "16px"; 
            resultDiv.style.lineHeight = "1.5";
            resultDiv.style.fontWeight = "600";
            resultDiv.style.color = "#e74c3c";
        }
    }
</script>