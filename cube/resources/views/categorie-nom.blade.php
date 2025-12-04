<!DOCTYPE html>
<html>
<head>
    <title>Catégories</title>
</head>
<body>
    <h1>CATÉGORIES</h1>
    
    @foreach($categorie as $categorie)
        <div>
            <input type="checkbox" id="cat-{{ $loop->index }}" value="{{ $categorie->nomcategorie }}">
            <label for="cat-{{ $loop->index }}">
                {{ $categorie->nomcategorie }} ({{ $categorie->count }})
        
            </label>
        </div>
    @endforeach
</body>
</html>