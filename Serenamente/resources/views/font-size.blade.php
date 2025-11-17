<x-app-layout>

<style>
    /* Wrapper centrado */
.settings-wrapper {
    display: flex;
    justify-content: center;
    padding: 40px;
    background: #f3f4f6;
}

/* Tarjeta principal */
.settings-card {
    width: 450px;
    padding: 25px 30px;
    background: #ffffff;
    border-radius: 18px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
}

/* Título */
.settings-title {
    font-size: 26px;
    font-weight: 600;
    color: #5a0f26; /* Granate */
    margin-bottom: 25px;
    border-left: 5px solid #5a0f26;
    padding-left: 12px;
}

/* Contenedor botones */
.settings-buttons {
    display: flex;
    gap: 15px;
    margin-bottom: 25px;
}

/* Botones tamaño de texto */
.size-btn {
    flex: 1;
    padding: 10px 0;
    font-size: 18px;
    background: #5a0f26;
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.25s;
    font-weight: 500;
}

.size-btn:hover {
    background: #7c1233;
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(0,0,0,0.15);
}

/* Texto ejemplo */
.example-text {
    display: block;
    margin-bottom: 8px;
    font-size: 17px;
    color: #333;
}

</style>

    <div class="settings-wrapper">
        <div class="settings-card">
            <h3 class="settings-title">Accesibilidad</h3>

            <div class="settings-buttons" x-data>
                <button class="size-btn" @click="$store.font.decrease()">A -</button>
                <button class="size-btn" @click="$store.font.reset()">A</button>
                <button class="size-btn" @click="$store.font.increase()">A +</button>
            </div>

            <p class="example-text">Texto de ejemplo</p>
            <span class="example-text">Otro texto de ejemplo</span>
        </div>
    </div>

</x-app-layout>
