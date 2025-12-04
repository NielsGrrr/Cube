<!DOCTYPE html>
<html>
<head>
    <title>COULEURS</title>
</head>
<body>
    <h1>COULEURS</h1>
    
    @foreach($effets as $effets)
        <div>
            <input type="checkbox" id="eff-{{ $loop->index }}" value="{{ $effets->nomcategorie }}">
            <label for="eff-{{ $loop->index }}">
                {{ $effets->effetpeinture }} ({{ $effets->nombre_couleurs }})
        
            </label>
        </div>
    @endforeach
</body>
</html>