<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalle de Comisión') }}
            </h2>
            <a href="{{ route('comisiones.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Médico</h3>
                            <p class="mt-1 text-lg text-gray-900">{{ $comisione->medico->nombre_completo }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Paciente Referido</h3>
                            <p class="mt-1 text-lg text-gray-900">{{ $comisione->paciente->nombre_completo }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Fecha de Comisión</h3>
                            <p class="mt-1 text-lg text-gray-900">{{ \Carbon\Carbon::parse($comisione->fecha_comision)->format('d/m/Y') }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Monto de Venta</h3>
                            <p class="mt-1 text-lg font-bold text-gray-900">S/ {{ number_format($comisione->monto_venta, 2) }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Porcentaje</h3>
                            <p class="mt-1 text-lg text-gray-900">{{ $comisione->porcentaje_comision }}%</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Monto de Comisión</h3>
                            <p class="mt-1 text-2xl font-bold text-primary">S/ {{ number_format($comisione->monto_comision, 2) }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Estado</h3>
                            <p class="mt-1">
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                    {{ $comisione->estado == 'PAGADA' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $comisione->estado }}
                                </span>
                            </p>
                        </div>
                    </div>

                    @if($comisione->concepto)
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-500">Concepto</h3>
                        <p class="mt-1 text-gray-900">{{ $comisione->concepto }}</p>
                    </div>
                    @endif

                    @if($comisione->observaciones)
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-500">Observaciones</h3>
                        <p class="mt-1 text-gray-900">{{ $comisione->observaciones }}</p>
                    </div>
                    @endif

                    @if($comisione->fecha_pago)
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-500">Fecha de Pago</h3>
                        <p class="mt-1 text-gray-900">{{ \Carbon\Carbon::parse($comisione->fecha_pago)->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif

                    <div class="flex items-center justify-end mt-6 pt-6 border-t space-x-3">
                        @if($comisione->estado == 'PENDIENTE')
                            <form action="{{ route('comisiones.pagar', $comisione->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150" onclick="return confirm('¿Marcar esta comisión como pagada?')">
                                    Marcar como Pagada
                                </button>
                            </form>
                            <a href="{{ route('comisiones.edit', $comisione) }}" class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition ease-in-out duration-150">
                                Editar
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
