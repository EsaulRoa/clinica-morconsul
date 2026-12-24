<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notas de Crédito y Débito') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('notas.create', ['tipo' => 'CREDITO']) }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-150 ease-in-out text-sm">
                    Nueva Nota de Crédito
                </a>
                <a href="{{ route('notas.create', ['tipo' => 'DEBITO']) }}" class="bg-primary hover:bg-primary-dark text-white font-bold py-2 px-4 rounded transition duration-150 ease-in-out text-sm">
                    Nueva Nota de Débito
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Notas de Crédito -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-bold mb-4 text-red-600 border-b pb-2">Notas de Crédito</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Fecha</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Número</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Cliente</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Venta Ref.</th>
                                <th class="px-4 py-2 text-right text-xs font-bold text-gray-500 uppercase">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($notas_credito as $nota)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $nota->fecha_emision }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900 font-bold text-red-600">{{ $nota->serie }}-{{ $nota->numero }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $nota->cliente->nombre }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $nota->venta->serie }}-{{ $nota->venta->numero }}</td>
                                    <td class="px-4 py-2 text-sm text-right font-bold text-red-600">- S/ {{ number_format($nota->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $notas_credito->links() }}
                    </div>
                </div>
            </div>

            <!-- Notas de Débito -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-bold mb-4 text-primary border-b pb-2">Notas de Débito</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Fecha</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Número</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Cliente</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Venta Ref.</th>
                                <th class="px-4 py-2 text-right text-xs font-bold text-gray-500 uppercase">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($notas_debito as $nota)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $nota->fecha_emision }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900 font-bold text-primary">{{ $nota->serie }}-{{ $nota->numero }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $nota->cliente->nombre }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $nota->venta->serie }}-{{ $nota->venta->numero }}</td>
                                    <td class="px-4 py-2 text-sm text-right font-bold text-primary">+ S/ {{ number_format($nota->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $notas_debito->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
