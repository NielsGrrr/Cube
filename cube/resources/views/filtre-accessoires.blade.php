<style>
    .sort-container {
        display: flex;
        align-items: center;
        justify-content: flex-end; 
        margin-bottom: 20px;
        font-family: sans-serif;
        padding: 10px 0;
    }

    .dropdown {
        position: relative;
        display: inline-block;
        cursor: pointer;
        font-size: 14px;
        user-select: none;
        padding-bottom: 10px; 
        margin-bottom: -10px; 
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
        opacity: 0;
        transform: translateY(-10px); 
        transition: all 0.3s ease;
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
        visibility: visible;
        opacity: 1;
        transform: translateY(0);
    }

</style>

<div class="sort-container">
    
    <div class="dropdown" tabindex="0">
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