@extends('admin.dashboard-admin')

@section('admin-main')

    {{-- En-tête --}}
    <div class="page-header">
        <h1 class="page-title">AJOUTER UN VÉLO</h1>
        <a href="{{ url('/admin/velos') }}" class="btn-primary" style="background-color: #666;">
            <span>←</span> Retour
        </a>
    </div>

    <div class="table-container" style="padding: 40px;">
        
        {{-- Affichage des erreurs globales --}}
        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORMULAIRE PRINCIPAL --}}
        <form action="{{ url('/admin/velos/create') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- INFOS GÉNÉRALES --}}
            <h3 style="margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Informations Générales</h3>
            <div class="form-row">
                <div class="form-col">
                    <label>Nom du vélo *</label>
                    <input type="text" name="nomarticle" placeholder="Ex: CUBE Stereo Hybrid" required value="{{ old('nomarticle') }}">
                </div>
                <div class="form-col">
                    <label>Référence *</label>
                    <input type="text" name="reference" placeholder="Ex: REF-2024-01" required value="{{ old('reference') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label>Prix (€) *</label>
                    <input type="number" step="0.01" name="prix" required value="{{ old('prix') }}">
                </div>
                <div class="form-col">
                    <label>Poids (kg) *</label>
                    <input type="number" step="0.01" name="poids" required value="{{ old('poids') }}">
                </div>
                <div class="form-col">
                    <label>Stock (Qté) *</label>
                    <input type="number" name="qtestock" required value="{{ old('qtestock') }}" placeholder="Ex: 5">
                </div>
            </div>

            {{-- CARACTÉRISTIQUES --}}
            <h3 style="margin-top: 30px; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Caractéristiques</h3>
            
            {{-- Ligne 1 : Modèle & Millésime --}}
            <div class="form-row">
                <div class="form-col">
                    <label>Modèle *</label>
                    <div style="display: flex; gap: 10px;">
                        <select name="idmodele" id="select-modele" required style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                            <option value="">-- Choisir un modèle --</option>
                            @foreach($modeles as $mod)
                                <option value="{{ $mod->idmodele }}">{{ $mod->nommodele ?? $mod->libelle ?? 'Modèle '.$mod->idmodele }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn-primary" onclick="openModal('modele')" style="padding: 0 15px; font-weight: bold; font-size: 1.2rem;">+</button>
                    </div>
                </div>
                <div class="form-col">
                    <label>Millésime (Année) *</label>
                    <select name="idmillesime" required style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                        <option value="">-- Choisir une année --</option>
                        @foreach($millesimes as $mil)
                            <option value="{{ $mil->idmillesime }}">{{ $mil->annee ?? $mil->nommillesime ?? $mil->idmillesime }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-col">
                    <label>Usage *</label>
                    <select name="idusage" required style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                        <option value="">-- Choisir un usage --</option>
                        @foreach($usages as $usage)
                            <option value="{{ $usage->idusage }}">{{ $usage->nomusage }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Ligne 2 : Matériau & Couleur --}}
            <div class="form-row">
                <div class="form-col">
                    <label>Matériau *</label>
                    <select name="nommateriau" required style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                        <option value="">-- Choisir un matériau --</option>
                        @foreach($nomMateriaux as $mat)
                            <option value="{{ $mat }}">{{ $mat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-col">
                    <label>Forme du cadre *</label>
                    <select name="formecadre" required style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                        <option value="">-- Choisir une forme --</option>
                        @foreach($formeCadres as $forme)
                            <option value="{{ $forme }}">{{ $forme }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-col">
                    <label>Couleurs *</label>
                    {{-- Modification Ergonomique : Chips au lieu de Select Multiple --}}
                    <div class="color-selector">
                        @foreach($couleurs as $coul)
                            <label class="color-option">
                                <input type="checkbox" name="idcouleur[]" value="{{ $coul->idcouleur }}">
                                <span>{{ $coul->nomcouleur ?? $coul->nom ?? 'Couleur '.$coul->idcouleur }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <style>
                    .color-selector {
                        display: flex;
                        flex-wrap: wrap;
                        gap: 8px;
                        padding: 10px;
                        border: 1px solid #ddd;
                        border-radius: 4px;
                        background: #fff;
                    }
                    .color-option {
                        cursor: pointer;
                        margin: 0;
                    }
                    .color-option input {
                        display: none;
                    }
                    .color-option span {
                        display: inline-block;
                        padding: 6px 14px;
                        border: 1px solid #ccc;
                        border-radius: 20px;
                        background: #f1f1f1;
                        color: #333;
                        font-size: 0.9em;
                        transition: all 0.2s ease;
                        user-select: none;
                    }
                    .color-option span:hover {
                        background: #e2e2e2;
                    }
                    .color-option input:checked + span {
                        background: #333;
                        color: #fff;
                        border-color: #333;
                        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                    }
                </style>
            </div>

            {{-- Ligne 3 : Taille & Catégorie (Système en Cascade) --}}
<div class="form-row">
    <div class="form-col">
        <label>Tailles disponibles *</label>
        <div style="display: flex; flex-wrap: wrap; gap: 10px; padding: 10px; border: 1px solid #ddd; background: white; border-radius: 4px;">
            @foreach($tailles as $t)
                <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                    <input type="checkbox" name="tailles[]" value="{{ $t->idtaille }}" {{ (is_array(old('tailles')) && in_array($t->idtaille, old('tailles'))) ? 'checked' : '' }}>
                    <span>{{ $t->libelletaille }}</span>
                </label>
            @endforeach
        </div>
    </div>
    
    <div class="form-col" style="flex: 2;"> {{-- On donne plus d'espace à la catégorie --}}
        <label>Catégorie (Sélection étagée) *</label>
        
        {{-- Ce champ caché contient la VRAIE valeur envoyée à la base de données --}}
        <input type="hidden" name="idcategorie" id="final-category-input" required>

        <div style="display: flex; gap: 10px; align-items: flex-start;">
            
            {{-- 1. Choix Univers --}}
            <div style="flex: 1;">
                <select id="select-univers" onchange="onTypeChange()" class="category-select">
                    <option value="">Type</option>
                    @foreach($categories as $cat)
                        @if(!$cat->parent)
                            <option value="{{ $cat->idcategorie }}">{{ $cat->nomcategorie ?? $cat->nom ?? 'Catégorie '.$cat->idcategorie }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            {{-- 2. Choix Famille --}}
            <div style="flex: 1;">
                <select id="select-famille" onchange="onCategorieChange()" disabled class="category-select">
                    <option value="">Catégorie</option>
                    @foreach($categories as $cat)
                        @if($cat->parent)
                            @if($cat->enfant->isNotEmpty())
                                @foreach($cat->enfant as $enfant)
                                    <option value="{{ $enfant->idcategorie }}">{{ $enfant->nomcategorie ?? $enfant->nom ?? 'Catégorie '.$enfant->idcategorie }}</option>
                                @endforeach
                            @endif
                        @endif
                    @endforeach
                </select>
            </div>

            {{-- 3. Choix Sous-Famille --}}
            <div style="flex: 1;">
                <select id="select-sous-cat" onchange="onSousCatChange()" disabled class="category-select">
                    <option value="">Sous-catégorie</option>
                    @foreach($categories as $cat)
                        @if($cat->parent)
                            @if($cat->enfant->isNotEmpty())
                                @foreach($cat->enfant as $enfant)
                                    @if($enfant->enfant->isNotEmpty())
                                        @foreach($enfant->enfant as $petitEnfant)
                                            <option value="{{ $petitEnfant->idcategorie }}">{{ $petitEnfant->nomcategorie ?? $petitEnfant->nom ?? 'Catégorie '.$petitEnfant->idcategorie }}</option>
                                        @endforeach
                                    @endif
                                @endforeach
                            @endif
                        @endif
                    @endforeach
                </select>
            </div>

            {{-- Bouton Ajout Rapide --}}
            <button type="button" class="btn-primary" onclick="openModal('categorie')" style="padding: 0 12px; height: 42px; font-weight: bold; font-size: 1.2rem;">+</button>
        </div>
        
        {{-- Petit texte pour confirmer la sélection --}}
        <div style="margin-top: 5px; font-size: 0.85em; color: #666;">
            Sélectionné : <strong id="selection-display" style="color:#d32f2f;">Aucune</strong>
        </div>
    </div>
</div>

            {{-- Champs Spécifiques VAE (Cachés par défaut) --}}
            <div class="form-row" id="vae-specific-fields" style="display: none; background: #e3f2fd; padding: 15px; border-radius: 4px; border: 1px solid #90caf9;">
                <div class="form-col">
                    <label style="color: #0d47a1; font-weight: bold;">Type de VAE *</label>
                    <select name="idtypevae" id="select-type-vae" style="width: 100%; padding: 10px; border: 1px solid #90caf9;">
                        <option value="">-- Choisir un type --</option>
                        @foreach($typesVae as $type)
                            <option value="{{ $type->idtypevae }}">{{ $type->nomtypevae }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-col">
                    <label style="color: #0d47a1; font-weight: bold;">Batterie *</label>
                    <select name="idbatterie" id="select-batterie" style="width: 100%; padding: 10px; border: 1px solid #90caf9;">
                        <option value="">-- Choisir une batterie --</option>
                        @foreach($batteries as $bat)
                            <option value="{{ $bat->idtaillebatterie }}">{{ $bat->capacite_wh ?? $bat->capacite ?? $bat->nom ?? $bat->idtaillebatterie }} Wh</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Description --}}
            <div class="form-row single-col" style="margin-top: 20px;">
                <div class="form-col">
                    <label>Description</label>
                    <textarea name="description" rows="5" style="width: 100%; border: 1px solid #ddd; padding: 10px;">{{ old('description') }}</textarea>
                </div>
            </div>
            {{-- CARACTÉRISTIQUES TECHNIQUES --}}
<h3 style="margin-top: 30px; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
    Caractéristiques Techniques
</h3>

<div style="background: #f9f9f9; padding: 20px; border: 1px solid #e0e0e0; border-radius: 4px;">
    
    {{-- Container des caractéristiques --}}
    <div id="caracteristiques-container">
        <!-- Les lignes de caractéristiques seront ajoutées ici dynamiquement -->
    </div>

    {{-- Formulaire d'ajout --}}
    <div style="display: flex; gap: 10px; align-items: flex-end; margin-top: 15px; padding-top: 15px; border-top: 1px dashed #ccc;">
        
        {{-- 1. Type de caractéristique --}}
        <div style="flex: 1;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.9em;">Type *</label>
            <div style="display: flex; gap: 5px;">
                <select id="select-type-carac" onchange="updateCaracList()" style="flex: 1; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">-- Choisir un type --</option>
                    @foreach($typesCaracteristiques as $type)
                        <option value="{{ $type->idtypecaracteristique }}">{{ $type->nomtypecaracteristique }}</option>
                    @endforeach
                </select>
                <button type="button" onclick="openModalCarac('type')" class="btn-primary" style="padding: 0 12px; font-size: 1.2rem;">+</button>
            </div>
        </div>

        {{-- 2. Caractéristique --}}
        <div style="flex: 1;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.9em;">Caractéristique *</label>
            <div style="display: flex; gap: 5px;">
                <select id="select-caracteristique" disabled style="flex: 1; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">-- D'abord choisir un type --</option>
                </select>
                <button type="button" id="btn-add-carac" onclick="openModalCarac('caracteristique')" disabled class="btn-primary" style="padding: 0 12px; font-size: 1.2rem;">+</button>
            </div>
        </div>

        {{-- 3. Valeur --}}
        <div style="flex: 1;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.9em;">Valeur *</label>
            <input type="text" id="input-valeur-carac" placeholder="Ex: Shimano XT" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        {{-- 4. Bouton Ajouter --}}
        <button type="button" onclick="addCaracteristique()" class="btn-primary" style="padding: 10px 20px; white-space: nowrap;">
            ➕ Ajouter
        </button>
    </div>

    <p style="margin-top: 10px; font-size: 0.85em; color: #666;">
        💡 Ajoutez les caractéristiques techniques de votre vélo (transmission, freinage, roues, etc.)
    </p>
</div>
            {{-- Image & Dispo --}}
            <div class="form-row" style="margin-top: 20px;">
                <div class="form-col">
                    <label>Images du vélo (Multiple)</label>
                    <div class="mb-2 file-upload-wrapper">
                        <label style="border: 2px dashed #ccc; padding: 20px; width: 100%; text-align: center; cursor: pointer;">
                            <span class="file-upload-icon">+</span> Ajouter des photos
                            <input type="file" name="images[]" multiple style="display: none;" onchange="previewImages(event)">
                        </label>
                    </div>
                    <div id="preview-container" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;"></div>
                </div>
                <div class="form-col">
                    <label>Options</label>
                    <div class="checkbox-group clean">
                        <label>
                            <input type="checkbox" name="disponibiliteenligne" checked>
                            <span>Disponible en ligne</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">ENREGISTRER LE VÉLO</button>
            </div>
        </form>
    </div>


    {{-- --- LA MODALE (Système Pré-chargement PHP) --- --}}
    <div id="quickCreateModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; width: 450px; border-top: 5px solid #d32f2f; box-shadow: 0 10px 25px rgba(0,0,0,0.2); border-radius: 4px;">
            <h3 id="modalTitle" style="margin-top:0; margin-bottom: 20px; font-weight: 800; text-transform: uppercase; color: #333;">Ajouter</h3>
            
            <input type="hidden" id="targetType"> 
            
            {{-- Champ Nom --}}
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 5px; font-weight: 600;">Nom du nouvel élément *</label>
                <input type="text" id="newItemName" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" placeholder="Ex: VTT Electrique">
            </div>

            {{-- --- BLOC SPÉCIFIQUE CATÉGORIES --- --}}
            <div id="categorySpecifics" style="display: none; background: #f9f9f9; padding: 15px; border: 1px solid #eee; margin-bottom: 15px;">
                
                {{-- 1. Sélecteur de niveau (Visuel uniquement) --}}
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom: 5px; font-weight: 600;">Type de catégorie</label>
                    <select id="catLevel" onchange="updateParentVisibility()" style="width: 100%; padding: 8px; border: 1px solid #ccc;">
                        <option value="1">Type</option>
                        <option value="2">Catégorie</option>
                        <option value="3">Sous-catégorie</option>
                    </select>
                </div>

                {{-- 2. Liste des Parents pour Niveau 2 (Ce sont les Univers) --}}
                <div id="bloc-parent-niv1" style="display: none;">
                    <label style="display:block; margin-bottom: 5px; font-weight: 600;">Appartient à l'Univers : *</label>
                    <select id="parent-niv1-select" style="width: 100%; padding: 8px; border: 1px solid #ccc;">
                        <option value="">-- Choisir un Type --</option>
                        {{-- On boucle sur les données envoyées par le contrôleur --}}
                        @if(isset($parentsPourNiv2))
                            @foreach($parentsPourNiv2 as $cat1)
                                <option value="{{ $cat1->idcategorie }}">{{ $cat1->nomcategorie }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>

                {{-- 3. Liste des Parents pour Niveau 3 (Ce sont les Familles) --}}
                <div id="bloc-parent-niv2" style="display: none;">
                    <label style="display:block; margin-bottom: 5px; font-weight: 600;">Appartient à la Famille : *</label>
                    <select id="parent-niv2-select" style="width: 100%; padding: 8px; border: 1px solid #ccc;">
                        <option value="">-- Choisir une Catégorie --</option>
                        {{-- On boucle sur les données envoyées par le contrôleur --}}
                        @if(isset($parentsPourNiv3))
                            @foreach($parentsPourNiv3 as $cat2)
                                <option value="{{ $cat2->idcategorie }}">{{ $cat2->nomcategorie }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
            {{-- --- FIN BLOC CATÉGORIES --- --}}
            {{-- --- BLOC SPÉCIFIQUE CARACTÉRISTIQUES --- --}}
            <div id="caracSpecifics" style="display: none; background: #f9f9f9; padding: 15px; border: 1px solid #eee; margin-bottom: 15px;">
                <input type="hidden" id="carac-type-id">
                <p style="margin: 0; font-size: 0.9em; color: #666;">
                    Cette caractéristique sera ajoutée au type sélectionné.
                </p>
            </div>
            {{-- --- FIN BLOC CARACTÉRISTIQUES --- --}}

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" onclick="closeModal()" style="background: #e5e7eb; color: #333; border: none; padding: 10px 20px; font-weight: bold; cursor: pointer; border-radius: 4px;">ANNULER</button>
                <button type="button" onclick="saveNewItem()" style="background: #d32f2f; color: white; border: none; padding: 10px 20px; font-weight: bold; cursor: pointer; border-radius: 4px;">ENREGISTRER</button>
            </div>
        </div>
    </div>


    {{-- --- JAVASCRIPT --- --}}
    <script>
    // --- A. DONNÉES ET INITIALISATION ---
    
    // 1. Récupération des données brutes
    const rawData = @json($categories);

    // 2. CORRECTION DU BUG : On force la conversion en tableau
    // Si Laravel envoie un Objet, on le transforme en Tableau. Si c'est déjà un Tableau, on le garde.
    const allCategories = Array.isArray(rawData) ? rawData : Object.values(rawData || {});

    // Au chargement, on initialise l'Univers
    document.addEventListener('DOMContentLoaded', function() {
        // On vérifie si Blade a déjà présélectionné des valeurs (cas d'erreur de validation)
        const universSelect = document.getElementById('select-univers');
        
        // Initialisation de la liste Univers
        initUnivers();

        // Si une valeur est déjà là (old input), on déclenche la cascade
        if (universSelect.value) {
            onTypeChange();
            
            // Si une famille est là, on déclenche la sous-cat
            const familleSelect = document.getElementById('select-famille');
            if (familleSelect.value) {
                onCategorieChange();
            }
        }
    });

    // --- B. LOGIQUE IMAGE ---
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('preview');
            output.src = reader.result;
            output.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    // --- C. LOGIQUE CASCADE (Univers > Famille > Sous-cat) ---

    // 1. Initialisation Univers
    function initUnivers() {
        const universSelect = document.getElementById('select-univers');
        const oldVal = universSelect.value; // On garde la valeur si Blade l'a mise

        // On ne vide PAS le select si Blade l'a déjà rempli, sauf pour le nettoyer
        // Pour être sûr, on le vide et on le remplit proprement via JS
        universSelect.innerHTML = '<option value="">1. Univers...</option>';

        // Filtre : Ceux qui n'ont pas de parent ET qui sont des Vélos
        // On limite le choix aux racines pertinentes pour un vélo
        const allowedRoots = ['Vélos', 'Vélos Électriques'];
        
        const univers = allCategories.filter(c => 
            !c.cat_idcategorie && 
            allowedRoots.includes(c.nomcategorie)
        );
        
        univers.forEach(u => {
            const option = new Option(u.nomcategorie, u.idcategorie);
            if(u.idcategorie == oldVal) option.selected = true;
            universSelect.add(option);
        });
    }

    // 2. Changement Univers
    function onTypeChange() {
        const universSelect = document.getElementById('select-univers');
        const universId = universSelect.value;
        
        const familleSelect = document.getElementById('select-famille');
        const oldFamille = familleSelect.value; // Sauvegarde old value

        const sousCatSelect = document.getElementById('select-sous-cat');

        // Reset enfants
        familleSelect.innerHTML = '<option value="">Catégorie...</option>';
        sousCatSelect.innerHTML = '<option value="">Sous-catégorie...</option>';
        sousCatSelect.disabled = true;

        updateFinalValue(universId, getSelectedText('select-univers'));

        // --- GESTION VAE (Type & Batterie) ---
        const vaeFields = document.getElementById('vae-specific-fields');
        const universText = getSelectedText('select-univers');

        // On affiche si "Vélos Électriques" (avec ou sans accents) est sélectionné
        if (universText.includes('lectrique')) {
            vaeFields.style.display = 'flex';
            document.getElementById('select-type-vae').required = true;
            document.getElementById('select-batterie').required = true;
        } else {
            vaeFields.style.display = 'none';
            document.getElementById('select-type-vae').required = false;
            document.getElementById('select-batterie').required = false;
            // On vide les champs pour éviter d'envoyer des données inutiles
            document.getElementById('select-type-vae').value = "";
            document.getElementById('select-batterie').value = "";
        }

        if (!universId) {
            familleSelect.disabled = true;
            return;
        }

        // Filtre Familles
        const familles = allCategories.filter(c => c.cat_idcategorie == universId);
        
        if (familles.length > 0) {
            familleSelect.disabled = false;
            familles.forEach(f => {
                const option = new Option(f.nomcategorie, f.idcategorie);
                if(f.idcategorie == oldFamille) option.selected = true;
                familleSelect.add(option);
            });
        } else {
            familleSelect.disabled = true;
        }
    }

    // 3. Changement Famille
    function onCategorieChange() {
        const familleSelect = document.getElementById('select-famille');
        const familleId = familleSelect.value;

        const sousCatSelect = document.getElementById('select-sous-cat');
        const oldSous = sousCatSelect.value;

        sousCatSelect.innerHTML = '<option value="">3. Sous-cat...</option>';

        updateFinalValue(familleId, getSelectedText('select-famille'));

        if (!familleId) {
            sousCatSelect.disabled = true;
            return;
        }

        // Filtre Sous-Cats
        const sousCats = allCategories.filter(c => c.cat_idcategorie == familleId);

        if (sousCats.length > 0) {
            sousCatSelect.disabled = false;
            sousCats.forEach(s => {
                const option = new Option(s.nomcategorie, s.idcategorie);
                if(s.idcategorie == oldSous) option.selected = true;
                sousCatSelect.add(option);
            });
        } else {
            sousCatSelect.disabled = true;
        }
    }

    // 4. Changement Sous-Cat
    function onSousCatChange() {
        const id = document.getElementById('select-sous-cat').value;
        updateFinalValue(id, getSelectedText('select-sous-cat'));
    }

    // --- Utilitaires ---
    function updateFinalValue(id, text) {
        document.getElementById('final-category-input').value = id;
        const display = document.getElementById('selection-display');
        
        if (id) {
            display.innerText = text;
            display.style.color = "#2e7d32";
        } else {
            display.innerText = "Aucune sélection";
            display.style.color = "#d32f2f";
        }
    }

    function getSelectedText(selectId) {
        const sel = document.getElementById(selectId);
        if(sel.selectedIndex === -1) return "";
        return sel.options[sel.selectedIndex].text;
    }


    // --- D. LOGIQUE MODALE ---

    function updateParentVisibility() {
        var level = document.getElementById('catLevel').value;
        document.getElementById('bloc-parent-niv1').style.display = (level == '2') ? 'block' : 'none';
        document.getElementById('bloc-parent-niv2').style.display = (level == '3') ? 'block' : 'none';
    }

    function openModal(type) {
        document.getElementById('targetType').value = type;
        document.getElementById('newItemName').value = ''; 
        
        if (type === 'modele') {
            document.getElementById('modalTitle').innerText = 'NOUVEAU MODÈLE';
            document.getElementById('categorySpecifics').style.display = 'none';
        } else {
            document.getElementById('modalTitle').innerText = 'NOUVELLE CATÉGORIE';
            document.getElementById('categorySpecifics').style.display = 'block';
            document.getElementById('catLevel').value = '1';
            updateParentVisibility();
        }
        document.getElementById('quickCreateModal').style.display = 'flex';
        setTimeout(() => document.getElementById('newItemName').focus(), 100);
    }

    function closeModal() {
        document.getElementById('quickCreateModal').style.display = 'none';
    }

    function saveNewItem() {
    const type = document.getElementById('targetType').value;
    const name = document.getElementById('newItemName').value;
    const csrfToken = document.querySelector('input[name="_token"]').value;

    if(!name) { alert('Nom requis'); return; }

    let payload = { nom: name };
    let url = '';

    // Gestion selon le type
    if (type === 'modele') {
        url = '/admin/quick-create/modele';
    } 
    else if (type === 'categorie') {
        const level = document.getElementById('catLevel').value;
        let parentId = null;

        if (level == '2') parentId = document.getElementById('parent-niv1-select').value;
        else if (level == '3') parentId = document.getElementById('parent-niv2-select').value;

        if (level > 1 && !parentId) { alert("Veuillez choisir la catégorie parente."); return; }
        payload.cat_idcategorie = parentId;
        url = '/admin/quick-create/categorie';
    }
    else if (type === 'type') {
        url = '/admin/quick-create/type-caracteristique';
    }
    else if (type === 'caracteristique') {
        payload.idtype = document.getElementById('carac-type-id').value;
        url = '/admin/quick-create/caracteristique';
    }

    fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (type === 'modele') {
            const select = document.getElementById('select-modele');
            const option = new Option(data.nom, data.id);
            option.selected = true;
            select.add(option);
        } 
        else if (type === 'categorie') {
            const newCat = { 
                idcategorie: data.id, 
                nomcategorie: data.nom, 
                cat_idcategorie: payload.cat_idcategorie 
            };
            allCategories.push(newCat);
            
            const currentUnivers = document.getElementById('select-univers').value;
            const currentFamille = document.getElementById('select-famille').value;

            if (!newCat.cat_idcategorie) {
                initUnivers();
                document.getElementById('select-univers').value = newCat.idcategorie;
                onTypeChange();
            } 
            else if (newCat.cat_idcategorie == currentUnivers) {
                onTypeChange();
                document.getElementById('select-famille').value = newCat.idcategorie;
                onCategorieChange();
            }
            else if (newCat.cat_idcategorie == currentFamille) {
                onCategorieChange();
                document.getElementById('select-sous-cat').value = newCat.idcategorie;
                onSousCatChange();
            }
        }
        else if (type === 'type') {
            // Ajoute le nouveau type à la liste
            const newType = {
                idtypecaracteristique: data.id,
                nomtypecaracteristique: data.nom,
                caracteristiques: []
            };
            allTypesCarac.push(newType);
            
            const select = document.getElementById('select-type-carac');
            const option = new Option(data.nom, data.id);
            option.selected = true;
            select.add(option);
            updateCaracList();
        }
        else if (type === 'caracteristique') {
            // Ajoute la nouvelle caractéristique au type sélectionné
            const typeId = payload.idtype;
            const typeObj = allTypesCarac.find(t => t.idtypecaracteristique == typeId);
            
            if (typeObj) {
                if (!typeObj.caracteristiques) typeObj.caracteristiques = [];
                typeObj.caracteristiques.push({
                    idcaracteristique: data.id,
                    nomcaracteristique: data.nom
                });
            }
            
            updateCaracList();
            
            const caracSelect = document.getElementById('select-caracteristique');
            caracSelect.value = data.id;
        }
        
        closeModal();
    })
    .catch(err => {
        console.error(err);
        alert('Erreur lors de la création.');
    });
}
    </script>
    {{-- SortableJS pour le Drag & Drop --}}
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

    <script>
    // Stockage des fichiers pour manipulation
    let uploadedFiles = [];

    document.addEventListener('DOMContentLoaded', function() {
        // Init Sortable sur le conteneur de prévisualisation
        const container = document.getElementById('preview-container');
        new Sortable(container, {
            animation: 150,
            ghostClass: 'sortable-ghost'
        });

        // Interception de la soumission du formulaire
        document.querySelector('form').addEventListener('submit', function(e) {
            // On reconstruit l'input file avec l'ordre visuel
            const dataTransfer = new DataTransfer();
            const previewElements = document.querySelectorAll('#preview-container .preview-item');
            
            // Si on a des éléments prévisualisés
            if(previewElements.length > 0) {
                previewElements.forEach(el => {
                    const index = el.getAttribute('data-index');
                    if(uploadedFiles[index]) {
                        dataTransfer.items.add(uploadedFiles[index]);
                    }
                });
                // On met à jour l'input
                document.querySelector('input[name="images[]"]').files = dataTransfer.files;
            }
            // Le formulaire partira ensuite normalement avec les fichiers réordonnés
        });
    });

    function previewImages(event) {
        const container = document.getElementById('preview-container');
        container.innerHTML = ''; // Clear previous previews
        uploadedFiles = Array.from(event.target.files); // Stockage global
        
        uploadedFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'preview-item';
                div.setAttribute('data-index', index); // Lien vers le fichier dans le tableau
                div.style.cursor = 'move';
                div.style.position = 'relative';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.width = '100px';
                img.style.height = '100px';
                img.style.objectFit = 'cover';
                img.style.border = '1px solid #ddd';
                img.style.borderRadius = '4px';
                
                div.appendChild(img);
                container.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    }

    // ============================================
// GESTION DES CARACTÉRISTIQUES
// ============================================

// Données chargées depuis le serveur
const allTypesCarac = @json($typesCaracteristiques);
let caracteristiquesCounter = 0;

/**
 * Met à jour la liste des caractéristiques selon le type sélectionné
 */
function updateCaracList() {
    const typeId = document.getElementById('select-type-carac').value;
    const caracSelect = document.getElementById('select-caracteristique');
    const btnAddCarac = document.getElementById('btn-add-carac');
    
    caracSelect.innerHTML = '<option value="">-- Choisir une caractéristique --</option>';
    
    if (!typeId) {
        caracSelect.disabled = true;
        btnAddCarac.disabled = true;
        return;
    }
    
    caracSelect.disabled = false;
    btnAddCarac.disabled = false;
    
    // Trouve le type sélectionné
    const selectedType = allTypesCarac.find(t => t.idtypecaracteristique == typeId);
    
    if (selectedType && selectedType.caracteristiques) {
        selectedType.caracteristiques.forEach(carac => {
            const option = new Option(carac.nomcaracteristique, carac.idcaracteristique);
            caracSelect.add(option);
        });
    }
}

/**
 * Ajoute une caractéristique à la liste
 */
function addCaracteristique() {
    const typeId = document.getElementById('select-type-carac').value;
    const caracId = document.getElementById('select-caracteristique').value;
    const valeur = document.getElementById('input-valeur-carac').value.trim();
    
    // Validation
    if (!typeId) {
        alert('Veuillez sélectionner un type de caractéristique');
        return;
    }
    
    if (!caracId) {
        alert('Veuillez sélectionner une caractéristique');
        return;
    }
    
    if (!valeur) {
        alert('Veuillez entrer une valeur');
        return;
    }
    
    // Récupère les noms pour l'affichage
    const typeSelect = document.getElementById('select-type-carac');
    const caracSelect = document.getElementById('select-caracteristique');
    const typeNom = typeSelect.options[typeSelect.selectedIndex].text;
    const caracNom = caracSelect.options[caracSelect.selectedIndex].text;
    
    // Crée la ligne
    const container = document.getElementById('caracteristiques-container');
    const caracRow = document.createElement('div');
    caracRow.className = 'carac-row';
    caracRow.style.cssText = 'display: flex; justify-content: space-between; align-items: center; padding: 12px; background: white; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 8px;';
    
    caracRow.innerHTML = `
        <div style="flex: 1;">
            <strong style="color: #d32f2f;">${typeNom}</strong> → 
            <span style="color: #333;">${caracNom}</span>: 
            <em style="color: #666;">"${valeur}"</em>
        </div>
        <button type="button" onclick="removeCaracteristique(this)" style="background: #ff5252; color: white; border: none; padding: 5px 12px; border-radius: 4px; cursor: pointer; font-weight: bold;">
            ✕
        </button>
        <input type="hidden" name="caracteristiques[${caracteristiquesCounter}][idcaracteristique]" value="${caracId}">
        <input type="hidden" name="caracteristiques[${caracteristiquesCounter}][valeur]" value="${valeur}">
    `;
    
    container.appendChild(caracRow);
    caracteristiquesCounter++;
    
    // Reset des champs
    document.getElementById('input-valeur-carac').value = '';
    document.getElementById('select-caracteristique').selectedIndex = 0;
}

/**
 * Supprime une caractéristique
 */
function removeCaracteristique(btn) {
    btn.closest('.carac-row').remove();
}

/**
 * Ouvre la modale pour créer un type ou une caractéristique
 */
function openModalCarac(type) {
    document.getElementById('targetType').value = type;
    document.getElementById('newItemName').value = '';
    
    if (type === 'type') {
        document.getElementById('modalTitle').innerText = 'NOUVEAU TYPE DE CARACTÉRISTIQUE';
        document.getElementById('categorySpecifics').style.display = 'none';
        document.getElementById('caracSpecifics').style.display = 'none';
    } else {
        const typeId = document.getElementById('select-type-carac').value;
        if (!typeId) {
            alert('Veuillez d\'abord sélectionner un type de caractéristique');
            return;
        }
        document.getElementById('modalTitle').innerText = 'NOUVELLE CARACTÉRISTIQUE';
        document.getElementById('categorySpecifics').style.display = 'none';
        document.getElementById('caracSpecifics').style.display = 'block';
        document.getElementById('carac-type-id').value = typeId;
    }
    
    document.getElementById('quickCreateModal').style.display = 'flex';
    setTimeout(() => document.getElementById('newItemName').focus(), 100);
}
</script>
@endsection