@if($infos->lienvue360)
<!-- Modal Vue 360° -->
<div id="modal360" class="modal-360">
    <div class="modal-360-content">
        <div class="modal-360-header">
            <h3>Vue 360°</h3>
            <button id="close360Button" class="close-360">&times;</button>
        </div>
        <div class="viewer-360-container">
            <div class="viewer-360" id="viewer360">
                <img id="viewer360Image" src="" alt="Vue 360°">
                <div class="viewer-360-overlay">
                    <div class="viewer-360-icon">↔</div>
                    <p>Glissez pour tourner</p>
                </div>
                <div class="viewer-360-loading">
                    <div class="spinner"></div>
                    <p>Chargement... <span id="loadingPercent">0</span>%</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Configuration pour ce vélo spécifique
    window.vue360Config = {
        baseUrl: '{{ $infos->lienvue360 }}',
        totalFrames: 20
    };
</script>
@endif