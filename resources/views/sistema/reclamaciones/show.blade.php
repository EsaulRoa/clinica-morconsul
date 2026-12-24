<x-app-layout>
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Detalle de Reclamación</h1>
            <a href="{{ route('reclamaciones.index') }}" class="text-indigo-600 hover:text-indigo-900">&larr; Volver al listado</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Columna de detalles -->
            <div class="md:col-span-2 bg-white p-6 shadow-lg rounded-lg">
                <div class="mb-6 pb-4 border-b">
                    <div class="flex justify-between items-baseline">
                        <h3 class="text-lg font-semibold text-gray-900">Hoja de Reclamación N°: {{ $reclamacion->correlativo }}</h3>
                        <span class="text-sm text-gray-500">{{ $reclamacion->fecha_reclamacion->format('d/m/Y') }}</span>
                    </div>
                </div>

                <!-- Detalles del Consumidor -->
                <div class="mb-6">
                    <h4 class="font-bold text-gray-700 mb-2">1. Identificación del Consumidor</h4>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2">
                        <dt class="text-sm font-medium text-gray-500">Nombre Completo</dt><dd class="text-sm text-gray-900">{{ $reclamacion->nombre_completo }}</dd>
                        <dt class="text-sm font-medium text-gray-500">Documento</dt><dd class="text-sm text-gray-900">{{ $reclamacion->tipo_documento }}: {{ $reclamacion->numero_documento }}</dd>
                        <dt class="text-sm font-medium text-gray-500">Email</dt><dd class="text-sm text-gray-900">{{ $reclamacion->email }}</dd>
                        <dt class="text-sm font-medium text-gray-500">Teléfono</dt><dd class="text-sm text-gray-900">{{ $reclamacion->telefono }}</dd>
                        <dt class="text-sm font-medium text-gray-500 col-span-1">Dirección</dt><dd class="text-sm text-gray-900 col-span-1">{{ $reclamacion->direccion }}</dd>
                    </dl>
                </div>

                <!-- Detalle del Reclamo -->
                <div>
                    <h4 class="font-bold text-gray-700 mb-2">2. Detalle del Reclamo o Queja</h4>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2">
                        <dt class="text-sm font-medium text-gray-500">Tipo</dt><dd class="text-sm font-bold {{ $reclamacion->tipo_reclamacion == 'Reclamo' ? 'text-red-600' : 'text-yellow-600' }}">{{ $reclamacion->tipo_reclamacion }}</dd>
                        <dt class="text-sm font-medium text-gray-500">Bien</dt><dd class="text-sm text-gray-900">{{ $reclamacion->tipo_bien }}</dd>
                        @if($reclamacion->monto_reclamado)
                        <dt class="text-sm font-medium text-gray-500">Monto Reclamado</dt><dd class="text-sm text-gray-900">S/ {{ number_format($reclamacion->monto_reclamado, 2) }}</dd>
                        @endif
                    </dl>
                    <div class="mt-4">
                        <p class="text-sm font-medium text-gray-500">Descripción del reclamo:</p>
                        <p class="text-sm text-gray-800 bg-gray-50 p-3 rounded-md mt-1">{{ $reclamacion->detalle_reclamacion }}</p>
                    </div>
                    <div class="mt-4">
                        <p class="text-sm font-medium text-gray-500">Pedido del consumidor:</p>
                        <p class="text-sm text-gray-800 bg-gray-50 p-3 rounded-md mt-1">{{ $reclamacion->pedido_consumidor }}</p>
                    </div>
                </div>
            </div>

            <!-- Columna de respuesta -->
            <div class="bg-white p-6 shadow-lg rounded-lg">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-4">Gestión y Respuesta</h3>
                
                <div class="mb-4">
                    <p class="text-sm font-medium text-gray-500">Estado Actual</p>
                    <p class="text-lg font-bold
                        @switch($reclamacion->estado)
                            @case('Pendiente') text-gray-800 @break
                            @case('En Proceso') text-blue-800 @break
                            @case('Resuelto') text-green-800 @break
                            @case('Cerrado') text-gray-500 @break
                        @endswitch
                    ">{{ $reclamacion->estado }}</p>
                </div>

                <form action="{{ route('reclamaciones.responder', $reclamacion) }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="acciones_tomadas" class="block text-sm font-medium text-gray-700">Acciones Tomadas</label>
                            <textarea name="acciones_tomadas" id="acciones_tomadas" rows="6" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>{{ old('acciones_tomadas', $reclamacion->acciones_tomadas) }}</textarea>
                        </div>
                        <div>
                            <label for="estado" class="block text-sm font-medium text-gray-700">Cambiar Estado</label>
                            <select name="estado" id="estado" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                <option value="En Proceso" {{ $reclamacion->estado == 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                                <option value="Resuelto" {{ $reclamacion->estado == 'Resuelto' ? 'selected' : '' }}>Resuelto</o ption>
                                <option value="Cerrado" {{ $reclamacion->estado == 'Cerrado' ? 'selected' : '' }}>Cerrado</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Guardar Respuesta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
