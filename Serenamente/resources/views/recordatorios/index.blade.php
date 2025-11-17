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
        font-weight: bold;
        color: var(--vino-dark);
        margin-bottom: 20px;
        border-left: 6px solid var(--vino);
        padding-left: 10px;
    }

    .btn-add {
        background: var(--vino);
        border: none;
        padding: 10px 20px;
        font-weight: bold;
    }
    .btn-add:hover {
        background: var(--vino-dark);
        color: #fff;
    }

    .table-container {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.1);
    }

    table thead {
        background: var(--vino);
        color: white;
        text-align: center;
    }

    table tbody tr:hover {
        background: #f7e9eb;
    }

    /* Tabla centrada */
    .table-center {
        margin-left: auto;
        margin-right: auto;
        width: 85%; /* Ajusta aquí: 60% - 100% */
    }

    .btn-edit {
        background: var(--gold);
        border: none;
        color: #4A3B16;
        font-weight: bold;
    }
    .btn-edit:hover {
        background: #d4b160;
    }

    .btn-delete {
        background: #b62828;
        border: none;
        color: white;
        font-weight: bold;
    }
    .btn-delete:hover {
        background: #8b1c1c;
    }
</style>

<div class="max-w-5xl mx-auto px-6 py-6">

    <h2 class="title-section">Mis Recordatorios Médicos</h2>

    <a href="{{ route('recordatorios.create') }}" class="btn btn-add mb-4 text-white rounded">
        + Crear nuevo recordatorio
    </a>

    @if(session('success'))
        <div class="alert alert-success rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-container">
        <table class="table table-hover table-center">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Tipo</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recordatorios as $rec)
                <tr>
                    <td>{{ $rec->titulo }}</td>
                    <td>{{ $rec->fecha }}</td>
                    <td>{{ $rec->hora }}</td>
                    <td>{{ ucfirst($rec->tipo) }}</td>
                    <td class="text-center">
                        <a href="{{ route('recordatorios.edit', $rec->id) }}" class="btn btn-edit btn-sm rounded px-3">
                            Editar
                        </a>

                        <form action="{{ route('recordatorios.destroy', $rec->id) }}"
                              method="POST"
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete btn-sm rounded px-3">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

</x-app-layout>
