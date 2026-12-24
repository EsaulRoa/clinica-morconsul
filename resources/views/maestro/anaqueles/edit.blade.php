<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Anaquel: ') }} {{ $anaquel->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-8">
                    <form action="{{ route('anaqueles.update', $anaquel) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        @include('maestro.anaqueles.partials.form')

                        <div class="flex items-center justify-end mt-8 pt-6 border-t">
                            <a href="{{ route('anaqueles.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                                Cancelar
                            </a>
                            <x-primary-button>
                                {{ __('Actualizar Anaquel') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
