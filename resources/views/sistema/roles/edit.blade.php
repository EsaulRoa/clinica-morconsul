<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[10px] font-black text-primary uppercase tracking-[0.2em] mb-1">Seguridad y Acceso</p>
                <h2 class="font-extrabold text-3xl text-gray-800 leading-tight">Configurar Rol</h2>
            </div>
            <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-2xl border border-gray-100 shadow-sm">
                <div class="w-3 h-3 rounded-full animate-pulse bg-green-500"></div>
                <span class="text-xs font-bold text-gray-500 uppercase tracking-tighter">Modo Edición Activo</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl rounded-[2.5rem] border border-gray-100">
                <div class="p-8 md:p-12 text-gray-900">
                    
                    <form action="{{ route('roles.update', $role) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                            <!-- Información Básica -->
                            <div class="space-y-6">
                                <div>
                                    <x-input-label for="nombre" class="text-xs font-black uppercase tracking-widest text-primary mb-2" :value="__('Nombre Público del Rol')" />
                                    <x-text-input id="nombre" name="nombre" type="text" class="block w-full border-gray-200 rounded-2xl focus:ring-primary/20 focus:border-primary text-sm font-bold" :value="old('nombre', $role->nombre)" required />
                                    <p class="mt-2 text-[10px] text-gray-400">Identificador interno (Slug): <span class="font-mono bg-gray-50 px-1.5 py-0.5 rounded">{{ $role->slug }}</span></p>
                                </div>

                                <div>
                                    <x-input-label for="color_palette" class="text-xs font-black uppercase tracking-widest text-primary mb-2" :value="__('Tema Visual (Colores)')" />
                                    <select id="color_palette" name="color_palette" class="block w-full border-gray-200 rounded-2xl focus:ring-primary/20 focus:border-primary text-sm font-bold">
                                        @foreach($palettes as $key => $palette)
                                            <option value="{{ $key }}" {{ old('color_palette', $role->color_palette) == $key ? 'selected' : '' }}>
                                                🎨 {{ $palette['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <x-input-label for="descripcion" class="text-xs font-black uppercase tracking-widest text-primary mb-2" :value="__('Descripción o Notas')" />
                                <textarea id="descripcion" name="descripcion" rows="4" class="block w-full border-gray-200 rounded-2xl focus:ring-primary/20 focus:border-primary text-sm font-medium">{{ old('descripcion', $role->descripcion) }}</textarea>
                                <p class="mt-2 text-[10px] text-gray-400">Describa brevemente las responsabilidades de este rol.</p>
                            </div>
                        </div>

                        <!-- Matriz de Permisos -->
                        <div class="border-t border-gray-100 pt-12">
                            <div class="flex items-center gap-4 mb-10">
                                <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center text-primary">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04M12 2.944V22m0-19.056c-2.288 0-4.47.691-6.32 1.904m6.32-1.904c2.288 0 4.47.691 6.32 1.904M6.32 4.848a11.916 11.955 0 00-4.32 8.152a11.955 11.955 0 005.618 9.04m10.764-17.2a11.955 11.955 0 014.32 8.152a11.955 11.955 0 01-5.618 9.04"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-gray-800 tracking-tight">Matriz de Permisos Dinámicos</h3>
                                    <p class="text-xs text-gray-400 font-medium">Seleccione las llaves de acceso para este grupo de usuarios.</p>
                                </div>
                            </div>

                            <div class="space-y-6">
                                @foreach($permisos as $modulo => $items)
                                    @php
                                        // Verificar si hay algún permiso seleccionado de este módulo para auto-expandir
                                        $selectedCountInModule = collect($rolePermisos)->intersect($items->pluck('id'))->count();
                                    @endphp
                                    <div class="relative bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm transition-all duration-300 hover:shadow-md"
                                         x-data="{
                                            expanded: {{ $selectedCountInModule > 0 ? 'true' : 'false' }},
                                            permisosModulo: {{ $items->pluck('id')->toJson() }},
                                            selectedCount: {{ $selectedCountInModule }},
                                            updateState() {
                                                this.selectedCount = this.permisosModulo.filter(id => {
                                                    const el = document.getElementById('permiso_{{ md5($modulo) }}_' + id);
                                                    return el && el.checked;
                                                }).length;
                                                
                                                const mcb = this.$refs.masterCheckbox;
                                                if(mcb) {
                                                    mcb.checked = this.selectedCount > 0 && this.selectedCount === this.permisosModulo.length;
                                                    mcb.indeterminate = this.selectedCount > 0 && this.selectedCount < this.permisosModulo.length;
                                                }
                                            },
                                            toggleAll(event) {
                                                const checked = event.target.checked;
                                                this.permisosModulo.forEach(id => {
                                                    const el = document.getElementById('permiso_{{ md5($modulo) }}_' + id);
                                                    if(el) el.checked = checked;
                                                });
                                                if(checked && !this.expanded) this.expanded = true;
                                                this.updateState();
                                            },
                                            init() {
                                                setTimeout(() => { this.updateState(); }, 50);
                                            }
                                         }">
                                        
                                        <!-- Cabecera del Módulo -->
                                        <div class="flex items-center gap-4 cursor-pointer select-none" @click="if($event.target.tagName !== 'INPUT') expanded = !expanded;">
                                            <div class="flex items-center" @click.stop>
                                                <input type="checkbox" 
                                                       x-ref="masterCheckbox"
                                                       class="w-6 h-6 text-primary border-gray-300 rounded-xl focus:ring-primary/20 transition-all cursor-pointer bg-gray-50"
                                                       @change="toggleAll">
                                            </div>
                                            <h4 class="text-base font-black text-gray-800 tracking-tight flex-1 flex items-center gap-3">
                                                Módulo: {{ ucfirst($modulo) }}
                                                <span class="text-[10px] font-bold text-primary bg-primary/10 border border-primary/20 px-2 py-0.5 rounded-full" x-text="selectedCount + ' / ' + permisosModulo.length"></span>
                                            </h4>
                                            
                                            <div class="text-gray-400 p-2 rounded-xl hover:bg-gray-50 transition-colors">
                                                <svg class="w-5 h-5 transition-transform duration-300" :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </div>
                                        </div>
                                        
                                        <!-- Lista de Permisos -->
                                        <div x-show="expanded" x-collapse x-cloak>
                                            <div class="h-px bg-gray-100 w-full mb-6 mt-4"></div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pb-2">
                                                @foreach($items as $permiso)
                                                    <label class="relative flex items-center p-4 bg-gray-50/50 border border-gray-100 rounded-2xl cursor-pointer hover:border-primary/30 hover:bg-white hover:shadow-lg hover:shadow-primary/5 transition-all group">
                                                        <div class="flex items-center h-5">
                                                            <input type="checkbox" 
                                                                id="permiso_{{ md5($modulo) }}_{{ $permiso->id }}" 
                                                                name="permisos[]" 
                                                                value="{{ $permiso->id }}" 
                                                                class="w-5 h-5 text-primary border-gray-200 rounded-lg focus:ring-primary/20 transition-all cursor-pointer"
                                                                {{ in_array($permiso->id, $rolePermisos) ? 'checked' : '' }}
                                                                @change="updateState">
                                                        </div>
                                                        <div class="ml-4">
                                                            <span class="text-[13px] font-black text-gray-700 group-hover:text-primary transition-colors block leading-tight">
                                                                {{ $permiso->nombre }}
                                                            </span>
                                                            <span class="text-[10px] text-gray-400 font-medium block mt-1.5 leading-tight italic">
                                                                {{ $permiso->descripcion }}
                                                            </span>
                                                        </div>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Footer de Acciones -->
                        <div class="mt-16 flex flex-col md:flex-row items-center justify-between gap-6 bg-gray-50 p-8 rounded-[2rem] border border-gray-100">
                            <div class="text-center md:text-left">
                                <p class="text-sm font-black text-gray-800">¿Finalizar configuración?</p>
                                <p class="text-xs text-gray-400 font-medium">Los cambios se aplicarán instantáneamente a todos los usuarios de este rol.</p>
                            </div>
                            <div class="flex items-center gap-4 w-full md:w-auto">
                                <a href="{{ route('roles.index') }}" class="flex-1 md:flex-none text-center px-8 py-4 text-xs font-black uppercase tracking-widest text-gray-400 hover:text-gray-600 transition-colors">
                                    Cancelar
                                </a>
                                <button type="submit" class="flex-1 md:flex-none px-10 py-4 bg-primary text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl shadow-xl shadow-primary/20 hover:bg-primary-dark hover:-translate-y-0.5 transition-all">
                                    Actualizar Seguridad
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-checkbox:checked {
            background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3e%3cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3e%3c/svg%3e");
        }
    </style>
</x-app-layout>
