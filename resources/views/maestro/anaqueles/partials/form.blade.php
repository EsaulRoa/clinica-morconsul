<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="col-span-2 md:col-span-1">
        <x-input-label for="nombre" :value="__('Nombre del Anaquel / Estante')" />
        <x-text-input id="nombre" name="nombre" type="text" class="mt-1 block w-full" :value="old('nombre', $anaquel->nombre ?? '')" required autofocus placeholder="Ej: Pasillo A - Estante 01" />
        <x-input-error class="mt-2" :messages="$errors->get('nombre')" />
    </div>

    <div class="col-span-2 md:col-span-1">
        <x-input-label for="sucursal_id" :value="__('Sucursal')" />
        <select id="sucursal_id" name="sucursal_id" class="mt-1 block w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm">
            <option value="">Seleccione una sucursal</option>
            @foreach($sucursales as $sucursal)
                <option value="{{ $sucursal->id }}" {{ old('sucursal_id', $anaquel->sucursal_id ?? '') == $sucursal->id ? 'selected' : '' }}>
                    {{ $sucursal->nombre }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('sucursal_id')" />
    </div>

    <div class="col-span-2">
        <x-input-label for="descripcion" :value="__('Descripción / Notas')" />
        <textarea id="descripcion" name="descripcion" class="mt-1 block w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="3" placeholder="Detalles sobre la ubicación o tipo de productos que contiene...">{{ old('descripcion', $anaquel->descripcion ?? '') }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('descripcion')" />
    </div>

    <div class="col-span-2">
        <label for="activo" class="inline-flex items-center">
            <input id="activo" type="checkbox" name="activo" value="1" {{ old('activo', $anaquel->activo ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
            <span class="ml-2 text-sm text-gray-600">{{ __('Ubicación Activa') }}</span>
        </label>
    </div>
</div>
