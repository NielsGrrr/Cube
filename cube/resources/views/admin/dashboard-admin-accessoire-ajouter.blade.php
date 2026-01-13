@extends('admin.dashboard-admin')

@section('admin-main')

    {{-- En-tête --}}
    <div class="page-header">
        <h1 class="page-title">AJOUTER UN ACCESSOIRE</h1>
        <a href="{{ url('/admin/accessoires') }}" class="btn-primary" style="background-color: #666;">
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
        <form action="{{ url('/admin/accessoires/create') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- INFOS GÉNÉRALES --}}
            <h3 style="margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Informations Générales</h3>
            <div class="form-row">
                <div class="form-col">
                    <label>Nom de l'accessoire *</label>
                    <input type="text" name="nomarticle" placeholder="Ex: Casque Urbain" required value="{{ old('nomarticle') }}">
                </div>
                <div class="form-col">
                    <label>Référence *</label>
                    <input type="text" name="reference" placeholder="Ex: ACC-2024-01" required value="{{ old('reference') }}">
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
                    <input type="number" name="qtestock" required value="{{ old('qtestock') }}" placeholder="Ex: 50">
                </div>
            </div>

            <div class="form-row">
                 <div class="form-col">
                    <label>Promotion (%)</label>
                    <input type="number" step="0.01" name="promotion" value="{{ old('promotion') }}" placeholder="Ex: 10">
                </div>
            </div>

             {{-- Catégorie (Système en Cascade) --}}
             <div class="form-row" style="margin-top: 20px;">
                <div class="form-col" style="flex: 2;">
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

            {{-- Description --}}
            <div class="form-row single-col" style="margin-top: 20px;">
                <div class="form-col">
                    <label>Description</label>
                    <textarea name="description" rows="5" style="width: 100%; border: 1px solid #ddd; padding: 10px;">{{ old('description') }}</textarea>
                </div>
            </div>

            {{-- Image & Dispo --}}
            <div class="form-row" style="margin-top: 20px;">
                <div class="form-col">
                    <label>Images de l'accessoire (Multiple)</label>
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
                <button type="submit" class="btn-primary">ENREGISTRER L'ACCESSOIRE</button>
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
                <input type="text" id="newItemName" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" placeholder="Ex: Accessoires Hiver">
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
                        {{-- On boucle sur les données envoyées par le contrôleur (parentsPourNiv2 doit être passé !) --}}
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
                        {{-- On boucle sur les données envoyées par le contrôleur (parentsPourNiv3 doit être passé !) --}}
                        @if(isset($parentsPourNiv3))
                            @foreach($parentsPourNiv3 as $cat2)
                                <option value="{{ $cat2->idcategorie }}">{{ $cat2->nomcategorie }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
            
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
    // (Voir SortableJS plus bas)

    // --- C. LOGIQUE CASCADE (Univers > Famille > Sous-cat) ---

    // 1. Initialisation Univers
    function initUnivers() {
        const universSelect = document.getElementById('select-univers');
        const oldVal = universSelect.value; // On garde la valeur si Blade l'a mise

        universSelect.innerHTML = '<option value="">1. Univers...</option>';

        // Filtre : Ceux qui n'ont pas de parent. 
        // Pour les accessoires, peut-être qu'on veut "Accessoires" ou autre racine ?
        // On va lister TOUTES les racines pour ne pas bloquer.
        const univers = allCategories.filter(c => !c.cat_idcategorie);
        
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
        const oldFamille = familleSelect.value; 

        const sousCatSelect = document.getElementById('select-sous-cat');

        // Reset enfants
        familleSelect.innerHTML = '<option value="">Catégorie...</option>';
        sousCatSelect.innerHTML = '<option value="">Sous-catégorie...</option>';
        sousCatSelect.disabled = true;

        updateFinalValue(universId, getSelectedText('select-univers'));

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
        
        document.getElementById('modalTitle').innerText = 'NOUVELLE CATÉGORIE';
        document.getElementById('categorySpecifics').style.display = 'block';
        document.getElementById('catLevel').value = '1';
        updateParentVisibility();
        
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

        if (type === 'categorie') {
            const level = document.getElementById('catLevel').value;
            let parentId = null;

            if (level == '2') parentId = document.getElementById('parent-niv1-select').value;
            else if (level == '3') parentId = document.getElementById('parent-niv2-select').value;

            if (level > 1 && !parentId) { alert("Veuillez choisir la catégorie parente."); return; }
            payload.cat_idcategorie = parentId;
            url = '/admin/quick-create/categorie';
        }

        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (type === 'categorie') {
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
            closeModal();
        })
        .catch(err => {
            console.error(err);
            alert('Erreur lors de la création.');
        });
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

    <script>
    let uploadedFiles = [];

    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('preview-container');
        new Sortable(container, {
            animation: 150,
            ghostClass: 'sortable-ghost'
        });

        document.querySelector('form').addEventListener('submit', function(e) {
            const dataTransfer = new DataTransfer();
            const previewElements = document.querySelectorAll('#preview-container .preview-item');
            
            if(previewElements.length > 0) {
                previewElements.forEach(el => {
                    const index = el.getAttribute('data-index');
                    if(uploadedFiles[index]) {
                        dataTransfer.items.add(uploadedFiles[index]);
                    }
                });
                document.querySelector('input[name="images[]"]').files = dataTransfer.files;
            }
        });
    });

    function previewImages(event) {
        const container = document.getElementById('preview-container');
        const files = event.target.files;

        // On n'efface pas les précédents, on ajoute ? (ici on va simplifier : on remplace ou on ajoute. 
        // Le code Velo "remplace" tout si on reclique, sauf si on gère un array global complexe. 
        // Ici on va faire simple : Reset à chaque fois pour l'instant ou gestion append.)
        // Le code Velo original faisait :
        // if(event.target.files) ... 
        
        // Pour faire simple et robuste comme le VeloController : 
        container.innerHTML = ''; 
        uploadedFiles = Array.from(files); // On stocke les nouveaux fichiers

        uploadedFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'preview-item';
                div.setAttribute('data-index', index);
                div.style.cssText = 'position: relative; width: 100px; height: 100px; border: 1px solid #ddd; border-radius: 4px; overflow: hidden; cursor: grab;';
                
                div.innerHTML = `
                    <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover;">
                    <button type="button" onclick="removeFile(this)" style="position: absolute; top: 0; right: 0; background: red; color: white; border: none; width: 20px; height: 20px; font-weight: bold; cursor: pointer;">×</button>
                `;
                container.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    }

    // Attention : supprimer un fichier est complexe avec l'input file standard sans AJAX.
    // L'astuce du DataTransfer au submit gère ça.
    function removeFile(btn) {
        const item = btn.parentNode;
        // On le supprime du DOM
        item.remove();
        // Il sera ignoré au submit car on ne parcourt que le DOM restant
    }
    </script>
@endsection
