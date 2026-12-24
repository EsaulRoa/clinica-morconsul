<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nueva Nota de ' . ($tipo == 'CREDITO' ? 'Crédito' : 'Débito')) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <form action="{{ route('notas.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="tipo" value="{{ $tipo }}">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="venta_id" value="Venta de Referencia" />
                                <select name="venta_id" id="venta_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">-- Seleccionar Venta --</option>
                                    @foreach(App\Models\Venta::latest()->take(20)->get() as $v)
                                        <option value="{{ $v->id }}" {{ (isset($venta) && $venta->id == $v->id) ? 'selected' : '' }}>
                                            {{ $v->serie }}-{{ $v->numero }} ({{ $v->cliente->nombre_completo }}) - Total: S/ {{ $v->total }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="sucursal_id" value="Sucursal" />
                                <select name="sucursal_id" id="sucursal_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                                    @foreach($sucursales as $sucursal)
                                        <option value="{{ $sucursal->id }}">{{ $sucursal->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="fecha_emision" value="Fecha de Emisión" />
                                <x-text-input type="date" name="fecha_emision" id="fecha_emision" value="{{ date('Y-m-d') }}" class="block mt-1 w-full" required />
                            </div>
                            <div>
                                <x-input-label for="total" value="Total de la Nota" />
                                <x-text-input type="number" step="0.01" name="total" id="total" value="{{ $venta->total ?? '0.00' }}" class="block mt-1 w-full" required />
                            </div>
                        </div>

                        <div class="mb-6">
                            <x-input-label for="motivo" value="Motivo / Sustento" />
                            <textarea name="motivo" id="motivo" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" placeholder="Ej: Devolución de producto, Error en precio, etc." required></textarea>
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('notas.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-500 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Cancelar
                            </a>
                            <x-primary-button class="{{ $tipo == 'CREDITO' ? 'bg-red-600' : 'bg-primary' }}">
                                {{ __('Emitir Nota') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
