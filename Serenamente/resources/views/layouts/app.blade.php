<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">
        <script src="https://unpkg.com/@fullcalendar/core@6.1.8/index.global.min.js"></script>
        <script src="https://unpkg.com/@fullcalendar/daygrid@6.1.8/index.global.min.js"></script>


    </head>

    
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>


        <script>
            (function(){
            // Crea el store cuando Alpine se inicialice.
            function createFontStore() {
                document.addEventListener('alpine:init', () => {
                Alpine.store('font', {
                    size: parseInt(localStorage.getItem('fontSize')) || 16,

                    // init será llamado automáticamente por Alpine cuando el store exista
                    init() {
                    document.documentElement.style.fontSize = this.size + 'px';
                    },

                    apply() {
                    document.documentElement.style.fontSize = this.size + 'px';
                    localStorage.setItem('fontSize', this.size);
                    },

                    set(size) {
                    this.size = Number(size);
                    this.apply();
                    },

                    increase() {
                    this.set(this.size + 2);
                    },

                    decrease() {
                    this.set(this.size - 2);
                    },

                    reset() {
                    this.set(16);
                    }
                });
                });

                // Si Alpine ya se inicializó antes de que este script corra, crea el store manualmente.
                if (window.Alpine && !Alpine.store || (window.Alpine && !Alpine.store('font') && typeof Alpine.store === 'function')) {
                try {
                    // si alpine ya arrancó, usamos Alpine.store directamente
                    if (window.Alpine && typeof Alpine.store === 'function') {
                    Alpine.store('font', {
                        size: parseInt(localStorage.getItem('fontSize')) || 16,
                        init() { document.documentElement.style.fontSize = this.size + 'px'; },
                        apply() { document.documentElement.style.fontSize = this.size + 'px'; localStorage.setItem('fontSize', this.size); },
                        set(size) { this.size = Number(size); this.apply(); },
                        increase() { this.set(this.size + 2); },
                        decrease() { this.set(this.size - 2); },
                        reset() { this.set(16); }
                    });
                    // Apply once immediately
                    Alpine.store('font').init();
                    }
                } catch (e) {
                    // no hacer nada si falla (evita romper la página)
                    console.warn('No se pudo inicializar Alpine store ahora:', e);
                }
                }
            }

            createFontStore();

            // Si usas Inertia/Turbo (navegación SPA), aplicar el tamaño en cada navegación
            // Escuchamos varios eventos comunes para mayor compatibilidad.
            const inertiaEvents = ['inertia:navigate', 'inertia:finish', 'turbo:load', 'turbolinks:load', 'DOMContentLoaded'];
            inertiaEvents.forEach(ev => {
                document.addEventListener(ev, () => {
                try {
                    const s = Alpine && Alpine.store && Alpine.store('font');
                    if (s && typeof s.apply === 'function') s.apply();
                } catch (err) { /* noop */ }
                });
            });

            })();
        </script>



    </body>
</html>
