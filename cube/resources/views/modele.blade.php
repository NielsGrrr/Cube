<!DOCTYPE html>
<html>
<head>
    <title>MODELE</title>
</head>
<body>
    <h1>MODELE</h1>
    
    @foreach($modele as $modele)
        <div>
            <input type="checkbox" id="eff-{{ $loop->index }}" value="{{ $modele->nommodele }}">
            <label for="eff-{{ $loop->index }}">
                {{ $modele->nommodele }} ({{ $modele->nombre_modeles }})
        
            </label>
        </div>
    @endforeach
</body>
</html>