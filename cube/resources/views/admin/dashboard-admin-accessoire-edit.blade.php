@extends('admin.dashboard-admin')

@section('admin-main')

    {{-- En-tête --}}
    <div class="page-header">
        <h1 class="page-title">MODIFIER L'ACCESSOIRE : {{ $accessoire->nomarticle }}</h1>
        <a href="{{ url('/admin/accessoires') }}" class="btn-primary" style="background-color: #666;">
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
        <form action="{{ url('/admin/accessoires/' . $accessoire->idarticle) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- INFOS GÉNÉRALES --}}
            <h3 style="margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Informations Générales</h3>
            <div class="form-row">
                <div class="form-col">
                    <label>Nom de l'accessoire *</label>
                    <input type="text" name="nomarticle" required value="{{ old('nomarticle', $accessoire->nomarticle) }}">
                </div>
                <div class="form-col">
                    <label>Référence *</label>
                    {{-- On gère le cas où la ref est sur l'article lié ou l'accessoire lui-même --}}
                    <input type="text" name="reference" required value="{{ old('reference', $accessoire->article->reference ?? $accessoire->reference) }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label>Prix (€) *</label>
                    <input type="number" step="0.01" name="prix" required value="{{ old('prix', $accessoire->prix) }}">
                </div>
                <div class="form-col">
                    <label>Stock (Qté) *</label>
                    <input type="number" name="qtestock" required value="{{ old('qtestock', $accessoire->qtestock) }}">
                </div>
            </div>

            {{-- CARACTÉRISTIQUES --}}
            <h3 style="margin-top: 30px; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Classification & Variantes</h3>

            {{-- Ligne 1 : Catégorie (Système en Cascade) --}}
            <div class="form-row">
                <div class="form-col" style="flex: 1;">
                    <label>Catégorie (Sélection étagée) *</label>
                    
                    {{-- Input caché avec la valeur actuelle pré-remplie --}}
                    <input type="hidden" name="idcategorie" id="final-category-input" required value="{{ $accessoire->idcategorie }}">
            
                    <div style="display: flex; gap: 10px; align-items: flex-start;">
                        <div style="flex: 1;">
                            <select id="select-univers" onchange="onUniversChange()" class="category-select">
                                <option value="">1. Univers...</option>
                            </select>
                        </div>
                        <div style="flex: 1;">
                            <select id="select-famille" onchange="onFamilleChange()" disabled class="category-select">
                                <option value="">2. Famille...</option>
                            </select>
                        </div>
                        <div style="flex: 1;">
                            <select id="select-sous-cat" onchange="onSousCatChange()" disabled class="category-select">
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
                    <textarea name="description" rows="5" style="width: 100%; border: 1px solid #ddd; padding: 10px;">{{ old('description', $accessoire->description) }}</textarea>
                </div>
            </div>

            {{-- Image & Dispo --}}
            <div class="form-row" style="margin-top: 20px;">
                <div class="form-col">
                    <label>Images de l'accessoire</label>
                    
                    <div class="mb-2 file-upload-wrapper">
                        <label style="border: 2px dashed #ccc; padding: 20px; width: 100%; text-align: center; cursor: pointer;">
                            <span class="file-upload-icon">+</span> Ajouter des photos
                            <input type="file" name="images[]" multiple style="display: none;" onchange="previewImages(event)">
                        </label>
                    </div>

                    <div id="photos-grid" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px;">
                        @if($accessoire->article && $accessoire->article->photos->isNotEmpty())
                            @foreach($accessoire->article->photos as $photo)
                                <div class="photo-item" data-id="{{ $photo->idphoto }}" style="position: relative; width: 100px; height: 100px; border: 1px solid #ddd; cursor: move;">
                                    <img src="{{ asset('img/' . $photo->lienphoto) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    <button type="button" onclick="deletePhoto({{ $photo->idphoto }}, this)" style="position: absolute; top: 0; right: 0; background: red; color: white; border: none; width: 20px; height: 20px; line-height: 20px; text-align: center; cursor: pointer;">&times;</button>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    
                    <div id="new-images-preview" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;"></div>
                </div>
                <div class="form-col">
                    <label>Options</label>
                    <div class="checkbox-group clean">
                        <label>
                            <input type="checkbox" name="disponibiliteenligne" {{ ($accessoire->article->disponibiliteenligne ?? $accessoire->disponibiliteenligne) ? 'checked' : '' }}>
                            <span>Disponible en ligne</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">METTRE À JOUR L'ACCESSOIRE</button>
            </div>
        </form>
    </div>

    {{-- --- LA MODALE (Création Catégorie Uniquement) --- --}}
    <div id="quickCreateModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; width: 450px; border-top: 5px solid #d32f2f; box-shadow: 0 10px 25px rgba(0,0,0,0.2); border-radius: 4px;">
            <h3 id="modalTitle" style="margin-top:0; margin-bottom: 20px; font-weight: 800; text-transform: uppercase; color: #333;">Ajouter</h3>
            <input type="hidden" id="targetType"> 
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 5px; font-weight: 600;">Nom *</label>
                <input type="text" id="newItemName" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            <div id="categorySpecifics" style="background: #f9f9f9; padding: 15px; border: 1px solid #eee; margin-bottom: 15px;">
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom: 5px; font-weight: 600;">Niveau</label>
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
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    
    <script>
    // --- GESTION DES PHOTOS (Identique) ---
    function previewImages(event) {
        const previewContainer = document.getElementById('new-images-preview');
        previewContainer.innerHTML = '';
        const files = event.target.files;
        if (files) {
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.width = '80px'; img.style.height = '80px'; img.style.objectFit = 'cover'; img.style.border = '1px dashed #ccc';
                    previewContainer.appendChild(img);
                }
                reader.readAsDataURL(file);
            });
        }
    }

    function deletePhoto(id, btn) {
        if(!confirm('Supprimer cette photo ?')) return;
        fetch(`/admin/photos/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) btn.parentElement.remove();
            else alert('Erreur lors de la suppression');
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const grid = document.getElementById('photos-grid');
        if(grid) {
            new Sortable(grid, {
                animation: 150,
                onEnd: function (evt) {
                    const orderedIds = Array.from(grid.children).map(item => item.getAttribute('data-id'));
                    fetch('/admin/photos/reorder', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value },
                        body: JSON.stringify({ order: orderedIds })
                    });
                }
            });
        }
    });

    // --- GESTION CATÉGORIES (Adapté pour Accessoires) ---
    const rawData = @json($categories);
    const allCategories = Array.isArray(rawData) ? rawData : Object.values(rawData || {});

    const currentCatId = {{ $accessoire->idcategorie ?? 'null' }};

    document.addEventListener('DOMContentLoaded', function() {
        initUnivers();
        if (currentCatId) {
            prefillCascadingSelects(currentCatId);
        }
    });

    // (La logique de cascade reste la même)
    function prefillCascadingSelects(targetId) {
        const targetCat = allCategories.find(c => c.idcategorie == targetId);
        if(!targetCat) return;

        let universId = null, familleId = null, sousCatId = null;

        if (!targetCat.cat_idcategorie) {
            universId = targetCat.idcategorie;
        } else {
            const parent = allCategories.find(c => c.idcategorie == targetCat.cat_idcategorie);
            if (parent && !parent.cat_idcategorie) {
                universId = parent.idcategorie; familleId = targetCat.idcategorie;
            } else if (parent) {
                const grandParent = allCategories.find(c => c.idcategorie == parent.cat_idcategorie);
                if (grandParent) {
                    universId = grandParent.idcategorie; familleId = parent.idcategorie; sousCatId = targetCat.idcategorie;
                }
            }
        }

        if (universId) { document.getElementById('select-univers').value = universId; onUniversChange(); }
        if (familleId) { document.getElementById('select-famille').value = familleId; onFamilleChange(); }
        if (sousCatId) { document.getElementById('select-sous-cat').value = sousCatId; onSousCatChange(); }
        else updateFinalValue(targetId, targetCat.nomcategorie);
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
        } else familleSelect.disabled = true;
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
        } else sousCatSelect.disabled = true;
    }

    function onSousCatChange() {
        const id = document.getElementById('select-sous-cat').value;
        updateFinalValue(id, getSelectedText('select-sous-cat'));
    }

    function updateFinalValue(id, text) {
        document.getElementById('final-category-input').value = id;
        const display = document.getElementById('selection-display');
        if (id) { display.innerText = text; display.style.color = "#2e7d32"; } 
        else { display.innerText = "Aucune sélection"; display.style.color = "#d32f2f"; }
    }
    function getSelectedText(id) {
        const sel = document.getElementById(id);
        return sel.selectedIndex > -1 ? sel.options[sel.selectedIndex].text : "";
    }

    // --- Modale (Catégorie Uniquement) ---
    function updateParentVisibility() {
        var level = document.getElementById('catLevel').value;
        document.getElementById('bloc-parent-niv1').style.display = (level == '2') ? 'block' : 'none';
        document.getElementById('bloc-parent-niv2').style.display = (level == '3') ? 'block' : 'none';
    }
    function openModal(type) {
        document.getElementById('targetType').value = 'categorie';
        document.getElementById('newItemName').value = ''; 
        document.getElementById('modalTitle').innerText = 'NOUVELLE CATÉGORIE';
        document.getElementById('categorySpecifics').style.display = 'block';
        document.getElementById('catLevel').value = '1';
        updateParentVisibility();
        document.getElementById('quickCreateModal').style.display = 'flex';
        setTimeout(() => document.getElementById('newItemName').focus(), 100);
    }
    function closeModal() { document.getElementById('quickCreateModal').style.display = 'none'; }
    
    function saveNewItem() {
        const name = document.getElementById('newItemName').value;
        const csrfToken = document.querySelector('input[name="_token"]').value;
        if(!name) { alert('Nom requis'); return; }
        
        let payload = { nom: name };
        const level = document.getElementById('catLevel').value;
        let parentId = null;
        if (level == '2') parentId = document.getElementById('parent-niv1-select').value;
        else if (level == '3') parentId = document.getElementById('parent-niv2-select').value;
        if (level > 1 && !parentId) { alert("Choisissez un parent"); return; }
        payload.cat_idcategorie = parentId; 

        fetch('/admin/quick-create/categorie', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            const newCat = { idcategorie: data.id, nomcategorie: data.nom, cat_idcategorie: payload.cat_idcategorie };
            allCategories.push(newCat);
            prefillCascadingSelects(document.getElementById('final-category-input').value);
            closeModal();
        })
        .catch(err => alert('Erreur création'));
    }
    </script>
@endsection