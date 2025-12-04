<div>
    <h3>Disponibilité en ligne</h3>
    
    @foreach($disponibiliteenligne as $dispo)
        @php
            $label = $dispo->disponibiliteenligne ? 'Disponible' : 'Non disponible';
        @endphp
         
        <div style="margin-bottom: 10px;">
            <input type="checkbox" 
                   id="disp-{{ $dispo->disponibiliteenligne }}" 
                   value="{{ $dispo->disponibiliteenligne }}">
                   
            <label for="disp-{{ $dispo->disponibiliteenligne }}">
                {{ $label }} ({{ $dispo->nombre_disponibiliteenligne }})
            </label>
        </div>
    @endforeach
</div>