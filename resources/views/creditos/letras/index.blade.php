<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Letras y Alertas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Alertas -->
            @if($alertas->count() > 0)
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700 font-bold">Alertas de Vencimiento de Letras:</p>
                            <ul class="mt-2 text-xs text-yellow-700 list-disc list-inside">
                                @foreach($alertas as $alerta)
                                    <li class="flex justify-between items-center mb-1">
                                        <span>{{ $alerta->mensaje }} (Vence: {{ $alerta->letra->fecha_vencimiento }})</span>
                                        <form action="{{ route('letras.alerta.leida', $alerta->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-primary hover:underline ml-2">Marcar como leída</button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Letras por Pagar -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold mb-4 text-red-600 border-b pb-2">Letras por Pagar (Proveedores)</h3>
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-bold text-gray-500 uppercase">N° Letra</th>
                                    <th class="px-3 py-2 text-left text-xs font-bold text-gray-500 uppercase">Proveedor</th>
                                    <th class="px-3 py-2 text-left text-xs font-bold text-gray-500 uppercase">Venc.</th>
                                    <th class="px-3 py-2 text-right text-xs font-bold text-gray-500 uppercase">Monto</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-sm">
                                @foreach($letras_pagar as $letra)
                                    <tr>
                                        <td class="px-3 py-2 font-bold">{{ $letra->numero_letra }}</td>
                                        <td class="px-3 py-2">{{ $letra->proveedor->nombre }}</td>
                                        <td class="px-3 py-2 {{ $letra->fecha_vencimiento <= date('Y-m-d') ? 'text-red-600 font-bold' : '' }}">
                                            {{ $letra->fecha_vencimiento }}
                                        </td>
                                        <td class="px-3 py-2 text-right font-bold text-red-600">S/ {{ number_format($letra->monto, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $letras_pagar->links() }}
                        </div>
                    </div>
                </div>

                <!-- Letras por Cobrar -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold mb-4 text-green-600 border-b pb-2">Letras por Cobrar (Clientes)</h3>
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-bold text-gray-500 uppercase">N° Letra</th>
                                    <th class="px-3 py-2 text-left text-xs font-bold text-gray-500 uppercase">Cliente</th>
                                    <th class="px-3 py-2 text-left text-xs font-bold text-gray-500 uppercase">Venc.</th>
                                    <th class="px-3 py-2 text-right text-xs font-bold text-gray-500 uppercase">Monto</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-sm">
                                @foreach($letras_cobrar as $letra)
                                    <tr>
                                        <td class="px-3 py-2 font-bold">{{ $letra->numero_letra }}</td>
                                        <td class="px-3 py-2">{{ $letra->cliente->nombre }}</td>
                                        <td class="px-3 py-2 {{ $letra->fecha_vencimiento <= date('Y-m-d') ? 'text-red-600 font-bold' : '' }}">
                                            {{ $letra->fecha_vencimiento }}
                                        </td>
                                        <td class="px-3 py-2 text-right font-bold text-green-600">S/ {{ number_format($letra->monto, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $letras_cobrar->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
