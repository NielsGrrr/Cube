<!DOCTYPE html>
<html>
<head>
    <title>prix</title>
</head>
<body>
    <h1>prix</h1>
    <style>
        .slider{background-color: #000000ff; 
        padding: 30px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border-radius: 10px;
        }

        .range-slider{
            width: 300px;
            text-align: center;
            position: relative;
            padding-bottom: 20px;
        }

        .rangeValues{
            box-shadow: 0 0 20px rgba(31, 48, 197, 0.2);
            display: block;
            padding: 20px;
            font-size: 22px;
            margin-bottom: 20px;

        }

        
        

        

        </style>

        <div class="slider">
            <p>Filtrer par prix</p>
            <div class="range-slider">
              <span class="rangeValues"></span>
              <input type="range" value ="1000" min="0" max="5000" step="1">
                <input type="range" value ="1000" min="0" max="5000" step="1">

            </div>

        </div>





    
    
    @foreach($prix as $prix)
        <div>
            <input type="checkbox" id="pr-{{ $loop->index }}" value="{{ $prix->prix }}">
            <label for="pr-{{ $loop->index }}">
                {{ $prix->prix }} 
        
            </label>
        </div>
    @endforeach
</body>
</html>