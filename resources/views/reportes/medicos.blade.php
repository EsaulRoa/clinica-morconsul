<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Reporte de Productividad Médica') }}
            </h2>
            <a href="{{ route('reportes.index') }}" class="text-xs font-bold text-primary hover:underline">← Volver al Dashboard</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-6">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-400 text-xs uppercase tracking-widest font-black">
                                <th class="px-6 py-4">Médico</th>
                                <th class="px-6 py-4 text-center">Citas Totales</th>
                                <th class="px-6 py-4 text-center">Atendidas</th>
                                <th class="px-6 py-4 text-center">% Eficacia</th>
                                <th class="px-6 py-4">Progreso Visual</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 italic">
                            @foreach($productivity as $med)
                                <tr class="hover:bg-primary-light/50 transition not-italic">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-800">{{ $med->nombre_completo }}</div>
                                        <div class="text-xs text-gray-400">Colegiatura: {{ $med->documento_numero }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-center font-black text-gray-600">
                                        {{ $med->total_citas }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-black">
                                            {{ $med->atendidas }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center font-bold text-primary">
                                        @php
                                            $perc = $med->total_citas > 0 ? round(($med->atendidas / $med->total_citas) * 100) : 0;
                                        @endphp
                                        {{ $perc }}%
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="w-full bg-gray-100 rounded-full h-2">
                                            <div class="bg-primary h-2 rounded-full" style="width: {{ $perc }}%"></div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
