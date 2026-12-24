<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Cuenta Bancaria') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('cuentas.update', $cuenta) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Banco -->
                            <div>
                                <x-input-label for="banco_id" :value="__('Banco')" />
                                <select id="banco_id" name="banco_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($bancos as $banco)
                                        <option value="{{ $banco->id }}" {{ $cuenta->banco_id == $banco->id ? 'selected' : '' }}>{{ $banco->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Sucursal -->
                            <div>
                                <x-input-label for="sucursal_id" :value="__('Sucursal')" />
                                <select id="sucursal_id" name="sucursal_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($sucursales as $sucursal)
                                        <option value="{{ $sucursal->id }}" {{ $cuenta->sucursal_id == $sucursal->id ? 'selected' : '' }}>{{ $sucursal->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Número de Cuenta -->
                            <div>
                                <x-input-label for="numero_cuenta" :value="__('Número de Cuenta')" />
                                <x-text-input id="numero_cuenta" class="block mt-1 w-full" type="text" name="numero_cuenta" :value="old('numero_cuenta', $cuenta->numero_cuenta)" required />
                                <x-input-error :messages="$errors->get('numero_cuenta')" class="mt-2" />
                            </div>

                            <!-- CCI -->
                            <div>
                                <x-input-label for="numero_cci" :value="__('Número CCI')" />
                                <x-text-input id="numero_cci" class="block mt-1 w-full" type="text" name="numero_cci" :value="old('numero_cci', $cuenta->numero_cci)" />
                                <x-input-error :messages="$errors->get('numero_cci')" class="mt-2" />
                            </div>

                            <!-- Moneda -->
                            <div>
                                <x-input-label for="moneda" :value="__('Moneda')" />
                                <select id="moneda" name="moneda" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="PEN" {{ $cuenta->moneda == 'PEN' ? 'selected' : '' }}>Soles (PEN)</option>
                                    <option value="USD" {{ $cuenta->moneda == 'USD' ? 'selected' : '' }}>Dólares (USD)</option>
                                </select>
                            </div>

                            <!-- Saldo -->
                            <div>
                                <x-input-label for="saldo_actual" :value="__('Saldo Actual')" />
                                <x-text-input id="saldo_actual" class="block mt-1 w-full" type="number" step="0.01" name="saldo_actual" :value="old('saldo_actual', $cuenta->saldo_actual)" required />
                                <x-input-error :messages="$errors->get('saldo_actual')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button class="ms-3 bg-primary hover:bg-primary-dark">
                                {{ __('Actualizar Cuenta') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
