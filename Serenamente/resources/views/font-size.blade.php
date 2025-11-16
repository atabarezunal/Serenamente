@include('header')

<div class="settings-wrapper">

    <div class="settings-card">

        <h3 class="settings-title">Accesibilidad</h3>

        <div class="settings-buttons">
            <button class="btn btn-secondary" onclick="setFontSize('normal')">A -</button>
            <button class="btn btn-secondary" onclick="setFontSize('medium')">A</button>
            <button class="btn btn-secondary" onclick="setFontSize('large')">A +</button>
        </div>

        
        <p class="example-text">Texto de ejemplo</p>
        <span class="example-text">Texto de ejemplo</span>
        <p>asasd</p>
    </div>

</div>

<script src="{{('js/accessibility.js') }}"></script>
