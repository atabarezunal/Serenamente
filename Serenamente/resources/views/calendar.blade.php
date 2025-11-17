<x-app-layout>

<style>
    /* Fondo y centrado */
    .calendar-wrapper {
        display: flex;
        justify-content: center;
        padding: 40px;
        background: #f3f4f6;
    }

    /* Tarjeta estilo general */
    .calendar-card {
        width: 900px;
        padding: 25px 30px;
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    }

    /* Título */
    .calendar-title {
        font-size: 26px;
        font-weight: 600;
        color: #5a0f26; /* granate */
        margin-bottom: 25px;
        border-left: 5px solid #5a0f26;
        padding-left: 12px;
    }

    /* FullCalendar ajustes visuales */
    .fc-toolbar-title {
        color: #5a0f26;
        font-weight: 600;
    }

    .fc-button-primary {
        background: #5a0f26 !important;
        border: none !important;
    }

    .fc-button-primary:hover {
        background: #7c1233 !important;
    }

    .fc-daygrid-day-number {
        color: #5a0f26;
        font-weight: 600;
    }

    .fc-event {
        background: #5a0f26 !important;
        border: none !important;
        color: white !important;
        border-radius: 6px;
        font-size: 14px;
        padding: 2px 5px;
    }
</style>

<div class="calendar-wrapper">
    <div class="calendar-card">

        <h3 class="calendar-title">Calendario de Recordatorios</h3>

        <!-- Contenedor del calendario -->
        <div id="calendar"></div>

    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            events: '/recordatorios-json'
        });

        calendar.render();
    });
</script>


</x-app-layout>
