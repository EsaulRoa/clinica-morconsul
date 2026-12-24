<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Calendario de Citas Médicas') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('citas.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Ver Lista
                </a>

            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-6">
                <!-- Leyenda -->
                <div class="flex flex-wrap gap-4 mb-6 text-xs font-bold uppercase tracking-wider">
                    <div class="flex items-center"><span class="w-3 h-3 rounded-full bg-yellow-500 mr-2"></span> Pendiente</div>
                    <div class="flex items-center"><span class="w-3 h-3 rounded-full bg-blue-700 mr-2"></span> Confirmada</div>
                    <div class="flex items-center"><span class="w-3 h-3 rounded-full bg-green-500 mr-2"></span> Atendida</div>
                </div>

                <div id="calendar" class="min-h-[600px]"></div>
            </div>
        </div>
    </div>

    <!-- FullCalendar Dependencies -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <style>
        .fc { font-family: 'Figtree', sans-serif; }
        .fc .fc-button-primary { background-color: #2563eb; border-color: #2563eb; }
        .fc .fc-button-primary:hover { background-color: #1d4ed8; border-color: #1d4ed8; }
        .fc .fc-button-primary:disabled { background-color: #94a3b8; border-color: #94a3b8; }
        .fc-event { cursor: pointer; padding: 2px 4px; border-radius: 4px; }
        .fc-event-title { font-weight: 600; font-size: 0.75rem; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                locale: 'es',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                buttonText: {
                    today: 'Hoy',
                    month: 'Mes',
                    week: 'Semana',
                    day: 'Día'
                },
                slotMinTime: '07:00:00',
                slotMaxTime: '21:00:00',
                events: "{{ route('citas.events') }}",
                eventClick: function(info) {
                    window.location.href = `/citas/${info.event.id}/edit`;
                },
                allDaySlot: false,
                slotLabelFormat: {
                    hour: 'numeric',
                    minute: '2-digit',
                    omitZeroMinute: false,
                    meridiem: 'short'
                }
            });
            calendar.render();
        });
    </script>
</x-app-layout>
