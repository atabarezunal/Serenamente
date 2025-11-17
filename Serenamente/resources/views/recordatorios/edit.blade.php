<x-app-layout>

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

    .title-section {
        font-size: 28px;
        font-weight: 800;
        color: var(--vino-dark);
        margin-bottom: 20px;
        border-left: 6px solid var(--vino);
        padding-left: 12px;
    }

    .form-card {
        background: white;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }

    .form-label {
        color: var(--vino-dark);
        font-weight: 600;
    }

    .form-control {
        border-radius: 10px !important;
        border: 1px solid #ddd !important;
        padding: 10px 14px !important;
    }

    .form-control:focus {
        border-color: var(--vino) !important;
        box-shadow: 0 0 0 2px rgba(106, 27, 44, 0.25) !important;
    }

    .btn-update {
        background: var(--vino);
        padding: 10px 20px;
        font-weight: bold;
        border-radius: 10px;
        transition: .2s;
    }

    .btn-update:hover {
        background: var(--vino-dark);
    }

    .btn-back {
        background: var(--vino-light);
        padding: 10px 15px;
        border-radius: 10px;
        font-weight: 600;
    }
</style>

<div class="max-w-3xl mx-auto px-6 py-6">

    <h2 class="title-section">Editar Recordatorio Médico</h2>

    <div class="form-card">

        <form action="{{ route('recordatorios.update', $recordatorio->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control"
                       value="{{ $recordatorio->titulo }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3">{{ $recordatorio->descripcion }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control"
                       value="{{ $recordatorio->fecha }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Hora</label>
                <input type="time" name="hora" class="form-control"
                       value="{{ $recordatorio->hora }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-control">
                    <option value="medicamento" {{ $recordatorio->tipo == 'medicamento' ? 'selected' : '' }}>
                        Medicamento
                    </option>
                    <option value="cita" {{ $recordatorio->tipo == 'cita' ? 'selected' : '' }}>
                        Cita médica
                    </option>
                    <option value="chequeo" {{ $recordatorio->tipo == 'chequeo' ? 'selected' : '' }}>
                        Chequeo
                    </option>
                </select>
            </div>

            <div class="flex justify-between mt-6">
                <a href="{{ route('recordatorios.index') }}" class="btn-back text-white">
                    Volver
                </a>

                <button class="btn-update text-white">
                    Actualizar
                </button>
            </div>
        </form>

    </div>
</div>

</x-app-layout>
