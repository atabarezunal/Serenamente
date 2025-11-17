<svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
    <defs>
        <style>
            .vino { fill: #6A1B2C; }
            .vino-light { fill: #8B2F45; }
        </style>
    </defs>

    <!-- Círculo base (seguridad / calma) -->
    <circle cx="32" cy="32" r="28" class="vino" opacity="0.12"/>

    <!-- Inicial S en forma de abrazo / serenidad -->
    <path class="vino" d="
        M42 18
        C36 14 28 14 23 18
        C19 21 19 27 24 29
        L32 32
        C36 34 36 39 32 41
        C28 43 22 41 20 38

        " stroke="#6A1B2C" stroke-width="6" fill="none"
        stroke-linecap="round" stroke-linejoin="round" />

    <!-- Punto simbólico de mente/atención -->
    <circle cx="40" cy="22" r="4" class="vino-light" />
</svg>
