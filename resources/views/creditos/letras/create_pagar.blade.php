<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrar Letra por Pagar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <div class="mb-4 p-4 bg-gray-50 rounded">
                        <p><strong>Proveedor:</strong> {{ $cuenta->proveedor->nombre }}</p>
                        <p><strong>Cuenta Ref:</strong> {{ $cuenta->compra->serie ?? 'N/A' }}-{{ $cuenta->compra->numero ?? 'N/A' }}</p>
                        <p><strong>Saldo Actual:</strong> S/ {{ number_format($cuenta->saldo_actual, 2) }}</p>
                    </div>

                    <form action="{{ route('letras.store-pagar') }}" method="POST">
                        @csrf
                        <input type="hidden" name="cuenta_por_pagar_id" value="{{ $cuenta->id }}">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="numero_letra" value="Número de Letra" />
                                <x-text-input type="text" name="numero_letra" id="numero_letra" class="block mt-1 w-full" required />
                            </div>
                            <div>
                                <x-input-label for="monto" value="Monto de la Letra" />
                                <x-text-input type="number" step="0.01" name="monto" id="monto" value="{{ $cuenta->saldo_actual }}" class="block mt-1 w-full" required />
                            </div>
                        </div>

                        <div class="mb-6">
                            <x-input-label for="fecha_vencimiento" value="Fecha de Vencimiento" />
                            <x-text-input type="date" name="fecha_vencimiento" id="fecha_vencimiento" class="block mt-1 w-full" required />
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('cuentas-pagar.show', $cuenta->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest">
                                Cancelar
                            </a>
                            <x-primary-button>
                                {{ __('Registrar Letra') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
