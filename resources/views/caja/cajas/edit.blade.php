<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Caja') }}: {{ $caja->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('cajas.update', $caja) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nombre -->
                            <div>
                                <x-input-label for="nombre" :value="__('Nombre de la Caja')" />
                                <x-text-input id="nombre" class="block mt-1 w-full" type="text" name="nombre" :value="old('nombre', $caja->nombre)" required autofocus />
                                <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                            </div>

                            <!-- Sucursal -->
                            <div>
                                <x-input-label for="sucursal_id" :value="__('Sucursal')" />
                                <select id="sucursal_id" name="sucursal_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($sucursales as $sucursal)
                                        <option value="{{ $sucursal->id }}" {{ $caja->sucursal_id == $sucursal->id ? 'selected' : '' }}>{{ $sucursal->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Responsable -->
                            <div>
                                <x-input-label for="responsable_id" :value="__('Responsable')" />
                                <select id="responsable_id" name="responsable_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($usuarios as $usuario)
                                        <option value="{{ $usuario->id }}" {{ $caja->responsable_id == $usuario->id ? 'selected' : '' }}>{{ $usuario->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Moneda -->
                            <div>
                                <x-input-label for="moneda" :value="__('Moneda')" />
                                <select id="moneda" name="moneda" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="PEN" {{ $caja->moneda == 'PEN' ? 'selected' : '' }}>Soles (PEN)</option>
                                    <option value="USD" {{ $caja->moneda == 'USD' ? 'selected' : '' }}>Dólares (USD)</option>
                                </select>
                            </div>

                            <!-- Saldo Inicial -->
                            <div>
                                <x-input-label for="saldo_inicial" :value="__('Saldo Inicial')" />
                                <x-text-input id="saldo_inicial" class="block mt-1 w-full" type="number" step="0.01" name="saldo_inicial" :value="old('saldo_inicial', $caja->saldo_inicial)" required />
                                <x-input-error :messages="$errors->get('saldo_inicial')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button class="ms-3 bg-primary hover:bg-primary-dark">
                                {{ __('Actualizar Caja') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
