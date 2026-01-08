<style>

.sort-container {
    display: flex;
    align-items: center;
    justify-content: flex-end; 
    margin-bottom: 20px;
    font-family: sans-serif;
    padding: 10px 0;
}

.product-count {
    margin-right: auto; 
    font-size: 14px;
    color: #666;
    font-weight: bold;
}

.dropdown {
    position: relative;
    display: inline-block;
    cursor: pointer;
    font-size: 14px;
    user-select: none;
}

.sort-toggle {
    background: none;
    border: none;
    padding: 8px 15px;
    font-weight: bold;
    color: #333;
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 14px;
}

.arrow-down {
    margin-left: 5px;
    font-size: 16px;
    line-height: 1; 
}


.dropdown-menu {
    position: absolute;
    top: 100%; 
    right: 0; 
    background: white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 1000;
    min-width: 250px;
    border: 1px solid #ddd;
 
    visibility: hidden;
    display: none; 
    opacity: 0;
    transition: all 0.2s ease-in-out;
}


.dropdown-menu.show {
    display: block;
    opacity: 1;
}


.dropdown-item {
    display: block;
    padding: 10px 15px;
    color: #333;
    text-decoration: none;
    white-space: nowrap;
}


.dropdown-item:hover {
    background-color: #f5f5f5;
}

.dropdown:hover .dropdown-menu {
        display: block;
        visibility: visible;
        opacity: 1;
        transform: translateY(0);
    }


</style>

<div class="sort-container">
    
    <div class="dropdown">
        <button id="sort-toggle" class="sort-toggle">
            TRIER PAR : 
            <span class="arrow-down">⌄</span>
        </button>

    <div id="sort-menu" class="dropdown-menu">
    
    <a href="{{ request()->fullUrlWithQuery(['tri' => 'default']) }}" class="dropdown-item">
        PERTINENCE
    </a>
    
    <a href="{{ request()->fullUrlWithQuery(['tri' => 'nom_asc']) }}" class="dropdown-item">
        NOM, A À Z
    </a>
    
    <a href="{{ request()->fullUrlWithQuery(['tri' => 'nom_desc']) }}" class="dropdown-item">
        NOM, Z À A
    </a>
    
    <a href="{{ request()->fullUrlWithQuery(['tri' => 'prix_asc']) }}" class="dropdown-item {{ request('tri') == 'prix_asc' ? 'active' : '' }}">
        PRIX, CROISSANT
    </a>
    
    <a href="{{ request()->fullUrlWithQuery(['tri' => 'prix_desc']) }}" class="dropdown-item {{ request('tri') == 'prix_desc' ? 'active' : '' }}">
        PRIX, DÉCROISSANT
    </a>
    
    <a href="{{ request()->fullUrlWithQuery(['tri' => 'ref_asc']) }}" class="dropdown-item">
        RÉFÉRENCE, A TO Z
    </a>
    
    <a href="{{ request()->fullUrlWithQuery(['tri' => 'ref_desc']) }}" class="dropdown-item">
        RÉFÉRENCE, Z TO A
    </a>

</div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sortToggle = document.getElementById('sort-toggle');
    const dropdownMenu = document.getElementById('sort-menu');
    const dropdownContainer = document.querySelector('.dropdown');

    if (sortToggle && dropdownMenu) {
        sortToggle.addEventListener('click', function(event) {
            dropdownMenu.classList.toggle('show');
            event.stopPropagation(); 
        });

        document.addEventListener('click', function(event) {
            if (!dropdownContainer.contains(event.target) && dropdownMenu.classList.contains('show')) {
                dropdownMenu.classList.remove('show');
            }
        });
        
        dropdownMenu.addEventListener('click', function(event) {
             event.stopPropagation(); 
             
        });
    }
});
</script>