@extends('admin.dashboard-admin')

@section('admin-main')

    {{-- En-tête --}}
    <div class="page-header">
        <h1 class="page-title">MODIFIER LE VÉLO : {{ $velo->nomarticle }}</h1>
        <a href="{{ url('/admin/velos') }}" class="btn-primary" style="background-color: #666;">
            <span>←</span> Retour
        </a>
    </div>

    <div class="table-container" style="padding: 40px;">
        
        {{-- Affichage des erreurs --}}
        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORMULAIRE DE MODIFICATION --}}
        {{-- Note l'ID dans l'URL et l'enctype pour l'image --}}
        <form action="{{ url('/admin/velos/' . $velo->idarticle) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') {{-- Indispensable pour l'update --}}

            {{-- INFOS GÉNÉRALES --}}
            <h3 style="margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Informations Générales</h3>
            <div class="form-row">
                <div class="form-col">
                    <label>Nom du vélo *</label>
                    {{-- On utilise old() avec en 2ème paramètre la valeur actuelle en BDD --}}
                    <input type="text" name="nomarticle" required value="{{ old('nomarticle', $velo->nomarticle) }}">
                </div>
                <div class="form-col">
                    <label>Référence *</label>
                    <input type="text" name="reference" required value="{{ old('reference', $velo->article->reference) }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label>Prix (€) *</label>
                    <input type="number" step="0.01" name="prix" required value="{{ old('prix', $velo->prix) }}">
                </div>
                <div class="form-col">
                    <label>Poids (kg) *</label>
                    <input type="number" step="0.01" name="poids" required value="{{ old('poids', $velo->article->poids) }}">
                </div>
                <div class="form-col">
                    <label>Stock (Qté) *</label>
                    <input type="number" name="qtestock" required value="{{ old('qtestock', $velo->qtestock) }}">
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
                                <option value="{{ $mod->idmodele }}" {{ $velo->idmodele == $mod->idmodele ? 'selected' : '' }}>
                                    {{ $mod->nommodele ?? $mod->libelle ?? 'Modèle '.$mod->idmodele }}
                                </option>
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
                            <option value="{{ $mil->idmillesime }}" {{ $velo->idmillesime == $mil->idmillesime ? 'selected' : '' }}>
                                {{ $mil->annee ?? $mil->nommillesime }}
                            </option>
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
                            <option value="{{ $mat }}" {{ $velo->cadre->nommateriau == $mat ? 'selected' : '' }}>
                                {{ $mat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-col">
                    <label>Forme du cadre *</label>
                    <select name="formecadre" required style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                        <option value="">-- Choisir une forme --</option>
                        @foreach($formeCadres as $forme)
                            <option value="{{ $forme }}" {{ $velo->cadre->formecadre == $forme ? 'selected' : '' }}>
                                {{ $forme }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-col">
                    <label>Couleur *</label>
                    <select name="idcouleur" required style="width: 100%; padding: 10px; border: 1px solid #ddd;">
                        <option value="">-- Choisir une couleur --</option>
                        @foreach($couleurs as $coul)
                            <option value="{{ $coul->idcouleur }}" {{ $velo->idcouleur == $coul->idcouleur ? 'selected' : '' }}>
                                {{ $coul->nomcouleur ?? $coul->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Ligne 3 : Taille & Catégorie (Système en Cascade) --}}
            <div class="form-row">
                <div class="form-col">
                    <label>Tailles disponibles *</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; padding: 10px; border: 1px solid #ddd; background: white; border-radius: 4px;">
                        @foreach($tailles as $t)
                            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                                <input type="checkbox" name="tailles[]" value="{{ $t->idtaille }}" 
                                    {{ (is_array(old('tailles')) && in_array($t->idtaille, old('tailles'))) || (!old('tailles') && $velo->tailles->contains($t->idtaille)) ? 'checked' : '' }}>
                                <span>{{ $t->libelletaille }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                
                <div class="form-col" style="flex: 2;">
                    <label>Catégorie (Sélection étagée) *</label>
                    
                    {{-- Input caché avec la valeur actuelle pré-remplie --}}
                    <input type="hidden" name="idcategorie" id="final-category-input" required value="{{ $velo->idcategorie }}">
            
                    <div style="display: flex; gap: 10px; align-items: flex-start;">
                        {{-- Les selects sont vides au départ, le JS va les remplir et les sélectionner --}}
                        <div style="flex: 1;">
                            <select id="select-univers" onchange="onUniversChange()" style="width: 100%; padding: 10px; border: 1px solid #ddd; background-color: #f8f9fa;">
                                <option value="">1. Univers...</option>
                            </select>
                        </div>
                        <div style="flex: 1;">
                            <select id="select-famille" onchange="onFamilleChange()" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; opacity: 0.6;">
                                <option value="">2. Famille...</option>
                            </select>
                        </div>
                        <div style="flex: 1;">
                            <select id="select-sous-cat" onchange="onSousCatChange()" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; opacity: 0.6;">
                                <option value="">3. Sous-cat...</option>
                            </select>
                        </div>
                        <button type="button" class="btn-primary" onclick="openModal('categorie')" style="padding: 0 12px; height: 42px; font-weight: bold; font-size: 1.2rem;">+</button>
                    </div>
                    <div style="margin-top: 5px; font-size: 0.85em; color: #666;">
                        Actuel : <strong id="selection-display" style="color:#d32f2f;">Chargement...</strong>
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div class="form-row single-col" style="margin-top: 20px;">
                <div class="form-col">
                    <label>Description</label>
                    <textarea name="description" rows="5" style="width: 100%; border: 1px solid #ddd; padding: 10px;">{{ old('description', $velo->description) }}</textarea>
                </div>
            </div>

            {{-- Image & Dispo --}}
            <div class="form-row" style="margin-top: 20px;">
                <div class="form-col">
                    <label>Images du vélo</label>
                    
                    {{-- Zone d'upload multiple --}}
                    <div class="mb-2 file-upload-wrapper">
                        <label style="border: 2px dashed #ccc; padding: 20px; width: 100%; text-align: center; cursor: pointer;">
                            <span class="file-upload-icon">+</span> Ajouter des photos
                            <input type="file" name="images[]" multiple style="display: none;" onchange="previewImages(event)">
                        </label>
                    </div>

                    {{-- Grille des images existantes (Sortable) --}}
                    <div id="photos-grid" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px;">
                        @if($velo->article && $velo->article->photos->isNotEmpty())
                            @foreach($velo->article->photos as $photo)
                                <div class="photo-item" data-id="{{ $photo->idphoto }}" style="position: relative; width: 100px; height: 100px; border: 1px solid #ddd; cursor: move;">
                                    <img src="{{ asset('img/' . $photo->lienphoto) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    <button type="button" onclick="deletePhoto({{ $photo->idphoto }}, this)" style="position: absolute; top: 0; right: 0; background: red; color: white; border: none; width: 20px; height: 20px; line-height: 20px; text-align: center; cursor: pointer;">&times;</button>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    
                    {{-- Prévisualisation des nouvelles images --}}
                    <div id="new-images-preview" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;"></div>
                </div>
                <div class="form-col">
                    <label>Options</label>
                    <div class="checkbox-group clean">
                        <label>
                            <input type="checkbox" name="disponibiliteenligne" {{ $velo->article->disponibiliteenligne ? 'checked' : '' }}>
                            <span>Disponible en ligne</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">METTRE À JOUR LE VÉLO</button>
            </div>
        </form>
    </div>

    {{-- --- LA MODALE (Identique à l'ajout) --- --}}
    <div id="quickCreateModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; width: 450px; border-top: 5px solid #d32f2f; box-shadow: 0 10px 25px rgba(0,0,0,0.2); border-radius: 4px;">
            <h3 id="modalTitle" style="margin-top:0; margin-bottom: 20px; font-weight: 800; text-transform: uppercase; color: #333;">Ajouter</h3>
            <input type="hidden" id="targetType"> 
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 5px; font-weight: 600;">Nom du nouvel élément *</label>
                <input type="text" id="newItemName" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            <div id="categorySpecifics" style="display: none; background: #f9f9f9; padding: 15px; border: 1px solid #eee; margin-bottom: 15px;">
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom: 5px; font-weight: 600;">Type</label>
                    <select id="catLevel" onchange="updateParentVisibility()" style="width: 100%; padding: 8px;">
                        <option value="1">Niveau 1 (Univers)</option>
                        <option value="2">Niveau 2 (Famille)</option>
                        <option value="3">Niveau 3 (Sous-famille)</option>
                    </select>
                </div>
                <div id="bloc-parent-niv1" style="display: none;">
                    <label style="display:block; margin-bottom: 5px; font-weight: 600;">Parent (Univers) *</label>
                    <select id="parent-niv1-select" style="width: 100%; padding: 8px;">
                        <option value="">-- Choisir --</option>
                        @foreach($parentsPourNiv2 as $cat1)
                            <option value="{{ $cat1->idcategorie }}">{{ $cat1->nomcategorie }}</option>
                        @endforeach
                    </select>
                </div>
                <div id="bloc-parent-niv2" style="display: none;">
                    <label style="display:block; margin-bottom: 5px; font-weight: 600;">Parent (Famille) *</label>
                    <select id="parent-niv2-select" style="width: 100%; padding: 8px;">
                        <option value="">-- Choisir --</option>
                        @foreach($parentsPourNiv3 as $cat2)
                            <option value="{{ $cat2->idcategorie }}">{{ $cat2->nomcategorie }}</option>
                        @endforeach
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
    {{-- SortableJS pour le Drag & Drop --}}
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    
    <script>
    // --- GESTION DES PHOTOS ---
    
    // 1. Prévisualisation des nouvelles images
    function previewImages(event) {
        const previewContainer = document.getElementById('new-images-preview');
        previewContainer.innerHTML = ''; // Reset
        
        const files = event.target.files;
        if (files) {
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.width = '80px';
                    img.style.height = '80px';
                    img.style.objectFit = 'cover';
                    img.style.border = '1px dashed #ccc';
                    previewContainer.appendChild(img);
                }
                reader.readAsDataURL(file);
            });
        }
    }

    // 2. Suppression d'une photo existante (Ajax)
    function deletePhoto(id, btn) {
        if(!confirm('Supprimer cette photo ?')) return;
        
        fetch(`/admin/photos/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                btn.parentElement.remove();
            } else {
                alert('Erreur lors de la suppression');
            }
        });
    }

    // 3. Drag & Drop (SortableJS)
    document.addEventListener('DOMContentLoaded', function() {
        const grid = document.getElementById('photos-grid');
        if(grid) {
            new Sortable(grid, {
                animation: 150,
                onEnd: function (evt) {
                    // On récupère le nouvel ordre
                    const orderedIds = Array.from(grid.children).map(item => item.getAttribute('data-id'));
                    
                    // Envoi au serveur
                    fetch('/admin/photos/reorder', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify({ order: orderedIds })
                    })
                    .then(res => res.json())
                    .then(data => {
                        console.log('Ordre mis à jour');
                    });
                }
            });
        }
    });

    // --- (Le reste du JS existant) ---
    const rawData = @json($categories);
    const allCategories = Array.isArray(rawData) ? rawData : Object.values(rawData || {});

    // ID de la catégorie actuelle du vélo (venant de PHP)
    const currentCatId = {{ $velo->idcategorie ?? 'null' }};

    document.addEventListener('DOMContentLoaded', function() {
        initUnivers();
        
        // --- LOGIQUE DE PRÉ-REMPLISSAGE EN CASCADE ---
        if (currentCatId) {
            prefillCascadingSelects(currentCatId);
        }
    });

    // Fonction Magique : Elle remonte l'arbre des parents pour trouver Univers > Famille > SousCat
    function prefillCascadingSelects(targetId) {
        const targetCat = allCategories.find(c => c.idcategorie == targetId);
        if(!targetCat) return;

        let universId = null;
        let familleId = null;
        let sousCatId = null;

        // Analyse du niveau de profondeur
        if (!targetCat.cat_idcategorie) {
            // C'est un Univers (Niveau 1)
            universId = targetCat.idcategorie;
        } else {
            const parent = allCategories.find(c => c.idcategorie == targetCat.cat_idcategorie);
            if (parent && !parent.cat_idcategorie) {
                // C'est une Famille (Niveau 2)
                universId = parent.idcategorie;
                familleId = targetCat.idcategorie;
            } else if (parent) {
                // C'est une Sous-Cat (Niveau 3) - Le parent a lui-même un parent
                const grandParent = allCategories.find(c => c.idcategorie == parent.cat_idcategorie);
                if (grandParent) {
                    universId = grandParent.idcategorie;
                    familleId = parent.idcategorie;
                    sousCatId = targetCat.idcategorie;
                }
            }
        }

        // Application des sélections
        if (universId) {
            document.getElementById('select-univers').value = universId;
            onUniversChange(); // Charge les familles
        }
        if (familleId) {
            document.getElementById('select-famille').value = familleId;
            onFamilleChange(); // Charge les sous-cats
        }
        if (sousCatId) {
            document.getElementById('select-sous-cat').value = sousCatId;
            onSousCatChange(); // Met à jour l'input final
        } else {
            // Si on s'est arrêté avant (ex: vélo classé juste dans "VTT"), on met à jour le texte final
            updateFinalValue(targetId, targetCat.nomcategorie);
        }
    }

    // --- (Le reste des fonctions est IDENTIQUE à la page Ajout) ---
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('preview');
            output.src = reader.result;
            output.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    function initUnivers() {
        const universSelect = document.getElementById('select-univers');
        universSelect.innerHTML = '<option value="">1. Univers...</option>';
        const univers = allCategories.filter(c => !c.cat_idcategorie);
        univers.forEach(u => universSelect.add(new Option(u.nomcategorie, u.idcategorie)));
    }

    function onUniversChange() {
        const universId = document.getElementById('select-univers').value;
        const familleSelect = document.getElementById('select-famille');
        const sousCatSelect = document.getElementById('select-sous-cat');

        familleSelect.innerHTML = '<option value="">2. Famille...</option>';
        sousCatSelect.innerHTML = '<option value="">3. Sous-cat...</option>';
        sousCatSelect.disabled = true;
        
        updateFinalValue(universId, getSelectedText('select-univers'));

        if (!universId) { familleSelect.disabled = true; return; }

        const familles = allCategories.filter(c => c.cat_idcategorie == universId);
        if (familles.length > 0) {
            familleSelect.disabled = false;
            familles.forEach(f => familleSelect.add(new Option(f.nomcategorie, f.idcategorie)));
        } else {
            familleSelect.disabled = true;
        }
    }

    function onFamilleChange() {
        const familleId = document.getElementById('select-famille').value;
        const sousCatSelect = document.getElementById('select-sous-cat');
        sousCatSelect.innerHTML = '<option value="">3. Sous-cat...</option>';
        
        updateFinalValue(familleId, getSelectedText('select-famille'));

        if (!familleId) { sousCatSelect.disabled = true; return; }

        const sousCats = allCategories.filter(c => c.cat_idcategorie == familleId);
        if (sousCats.length > 0) {
            sousCatSelect.disabled = false;
            sousCats.forEach(s => sousCatSelect.add(new Option(s.nomcategorie, s.idcategorie)));
        } else {
            sousCatSelect.disabled = true;
        }
    }

    function onSousCatChange() {
        const id = document.getElementById('select-sous-cat').value;
        updateFinalValue(id, getSelectedText('select-sous-cat'));
    }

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
    function getSelectedText(id) {
        const sel = document.getElementById(id);
        return sel.selectedIndex > -1 ? sel.options[sel.selectedIndex].text : "";
    }

    // --- Modale & Ajax (Copier-coller de l'ajout) ---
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
    function closeModal() { document.getElementById('quickCreateModal').style.display = 'none'; }
    
    function saveNewItem() {
        const type = document.getElementById('targetType').value;
        const name = document.getElementById('newItemName').value;
        const csrfToken = document.querySelector('input[name="_token"]').value;
        if(!name) { alert('Nom requis'); return; }
        let payload = { nom: name };
        if (type === 'categorie') {
            const level = document.getElementById('catLevel').value;
            let parentId = null;
            if (level == '2') parentId = document.getElementById('parent-niv1-select').value;
            else if (level == '3') parentId = document.getElementById('parent-niv2-select').value;
            if (level > 1 && !parentId) { alert("Choisissez un parent"); return; }
            payload.cat_idcategorie = parentId; 
        }
        const url = type === 'modele' ? '/admin/quick-create/modele' : '/admin/quick-create/categorie';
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
            } else {
                const newCat = { idcategorie: data.id, nomcategorie: data.nom, cat_idcategorie: payload.cat_idcategorie };
                allCategories.push(newCat);
                // Rafraîchir la vue actuelle si nécessaire
                prefillCascadingSelects(document.getElementById('final-category-input').value);
            }
            closeModal();
        })
        .catch(err => alert('Erreur création'));
    }
    </script>
@endsection