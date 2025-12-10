<x-app-layout>

    {{-- ENCABEZADO --}}
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-vino-dark leading-tight">
            Panel Principal
        </h2>
    </x-slot>

    {{-- ESTILOS PERSONALIZADOS --}}
    <style>
        :root {
            --vino: #6A1B2C;
            --vino-dark: #4A0F1F;
            --vino-light: #8B2F45;
            --gold: #E3C16F;
            --bg-light: #F9F4F5;
        }

        body {
            background: var(--bg-light);
        }

        .card {
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
            padding: 25px;
            transition: 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .welcome-box {
            background: var(--vino);
            color: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.15);
        }

        .welcome-title {
            font-size: 26px;z
            font-weight: bold;
        }

        .welcome-text {
            font-size: 16px;
            margin-top: 6px;
            opacity: 0.9;
        }

        .btn-dashboard {
            background: var(--gold);
            color: #4A3B16;
            font-weight: bold;
            border-radius: 8px;
            padding: 10px 20px;
            transition: 0.3s;
        }

        .btn-dashboard:hover {
            background: #d4b160;
        }
    </style>

    {{-- CONTENIDO --}}
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-6">

            {{-- TARJETA DE BIENVENIDA --}}
            <div class="welcome-box mb-8">
                <div class="welcome-title">¡Bienvenido a tu panel!</div>
                <div class="welcome-text">
                    Estás conectado correctamente. Explora tus opciones y gestiona tu información con facilidad.
                </div>
            </div>

            {{-- TARJETAS DE ACCESO RÁPIDO --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="card">
                    <h3 class="text-lg font-bold text-vino-dark mb-2">Recordatorios Médicos</h3>
                    <p class="text-gray-600 mb-4">Administra tus alertas, horarios y tratamientos fácilmente.</p>
                    <a href="{{ route('recordatorios.index') }}" class="btn-dashboard inline-block">Ir a recordatorios</a>
                </div>

                <div class="card">
                    <h3 class="text-lg font-bold text-vino-dark mb-2">Tu Perfil</h3>
                    <p class="text-gray-600 mb-4">Actualiza tus datos personales y configuración de cuenta.</p>
                    <a href="{{ route('profile.edit') }}" class="btn-dashboard inline-block">Editar perfil</a>
                </div>

                <div class="card">
                    <h3 class="text-lg font-bold text-vino-dark mb-2">Soporte Técnico</h3>
                    <p class="text-gray-600 mb-4">¿Necesitas ayuda? Nuestro equipo está para ti.</p>
                    <a href="{{ route('soporteTecnico.index') }}" class="btn-dashboard inline-block">Solicitar soporte</a>
                </div>

                <div class="card">
                    <h3 class="text-lg font-bold text-vino-dark mb-2">Accesibilidad</h3>
                    <p class="text-gray-600 mb-4">¿Deseas cambiar alguna configuracion?</p>
                    <a href="{{route('font-size.mostrar') }}" class="btn-dashboard inline-block">Ir a Confirguracion</a>
                </div>

                <div class="card">
                    <h3 class="text-lg font-bold text-vino-dark mb-2">Mi Calendario</h3>
                    <p class="text-gray-600 mb-4">Consulta tu Calendario</p>
                    <a href="{{route('calendar.mostrar') }}" class="btn-dashboard inline-block">Ir a Calendario</a>
                </div>

            </div>
        </div>
    </div>

</x-app-layout>
