<!DOCTYPE html>
<html>
<head>
    <title>Millesime</title>
</head>
<body>
    <h1>Millesime</h1>
    
    @foreach($millesime as $millesime)
        <div>
            <input type="checkbox" id="mill-{{ $loop->index }}" value="{{ $millesime->idmillesime }}">
            <label for="mill-{{ $loop->index }}">
                {{ $millesime->annee }} ({{ $millesime->nombre_millesime }})
        
            </label>
        </div>
    @endforeach
</body>
</html>