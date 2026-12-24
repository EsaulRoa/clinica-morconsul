@extends('layouts.public')

@section('content')
<div class="px-2 sm:px-4 relative z-10" 
     x-data="reservaForm()" 
     data-selected-especialidad="{{ $selectedEspecialidadId ?? '' }}" 
     data-selected-medico="{{ $selectedMedicoId ?? '' }}"
     data-precio-cita="{{ $config['precio_cita'] ?? 80.00 }}"
     data-is-autenticado="{{ $personaAutenticada ? 'true' : 'false' }}"
     data-doc-tipo="{{ $personaAutenticada->documento_tipo ?? old('documento_tipo', 'DNI') }}"
     data-doc-num="{{ $personaAutenticada->documento_numero ?? old('documento_numero', '') }}"
     data-nombres="{{ $personaAutenticada->nombres ?? old('nombres', '') }}"
     data-apellidos="{{ $personaAutenticada->apellidos ?? old('apellidos', '') }}"
     data-telefono="{{ $personaAutenticada->telefono ?? old('telefono', '') }}"
     data-email="{{ $personaAutenticada->email ?? old('email', '') }}"
     data-old-especialidad="{{ old('especialidad_id', '') }}"
     data-old-medico="{{ old('medico_id', '') }}"
     data-old-sucursal="{{ old('sucursal_id', '') }}"
     data-old-tipo-cita="{{ old('tipo_cita', 'PRIMERA_VEZ') }}"
     data-old-fecha="{{ old('fecha_cita', '') }}"
     data-old-hora="{{ old('hora', '') }}"
     data-has-errors="{{ $errors->any() ? 'true' : 'false' }}">
    <div class="bg-white/40 backdrop-blur-3xl p-5 sm:p-12 shadow-[0_50px_100px_-20px_rgba(0,0,0,0.15)] rounded-3xl sm:rounded-[3rem] border border-white/50">
        
        <!-- Header -->
        <div class="text-center mb-8 sm:mb-12">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black bg-cyan-50 text-cyan-600 mb-4 uppercase tracking-[0.2em] border border-cyan-100">
                Reserva en Línea
            </span>
            <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">Agendar <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-blue-600">Cita Médica</span></h1>
            <p class="text-sm sm:text-base text-slate-500 mt-4 font-medium max-w-2xl mx-auto">Seleccione su especialidad y médico de preferencia para agendar su atención.</p>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded-xl flex items-start animate-shake">
                <svg class="w-5 h-5 mr-3 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="font-bold text-sm">{{ session('error') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-amber-50 border-l-4 border-amber-500 text-amber-700 p-4 mb-8 rounded-xl shadow-sm">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <p class="font-black text-sm uppercase tracking-tight">Atención: Hay errores en el formulario</p>
                </div>
                <ul class="list-disc list-inside text-xs font-semibold space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Stepper -->
        <div class="flex justify-center mb-10">
            <div class="flex items-center w-full max-w-md relative">
                <div class="absolute left-0 top-5 w-full h-1 bg-slate-100 rounded-full"></div>
                <div class="absolute left-0 top-5 h-1 bg-cyan-500 rounded-full transition-all duration-500" :style="'width: ' + ((step - 1) * 50) + '%'"></div>
                
                <div class="flex justify-between w-full relative z-10">
                    <template x-for="i in [1, 2, 3]">
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-black transition-all duration-300 ring-4 ring-white shadow-lg"
                                 :class="step >= i ? 'bg-cyan-500 text-white' : 'bg-slate-100 text-slate-400'">
                                <span x-text="i"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('reserva.store') }}" class="space-y-8">
            @csrf
            
            <!-- PASO 1: Especialidad y Médico -->
            <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" class="space-y-6">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    <h2 class="text-lg font-bold text-slate-800 mb-6 flex items-center">
                        <span class="w-8 h-8 bg-cyan-100 text-cyan-600 rounded-lg flex items-center justify-center mr-3 text-sm">1</span>
                        Selección Médica
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Especialidad</label>
                            <select name="especialidad_id" x-model="formData.especialidad_id" @change="fetchMedicos()" class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500">
                                <option value="">Seleccione especialidad</option>
                                @foreach($especialidades as $esp)
                                    <option value="{{ $esp->id }}">{{ $esp->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Sede / Sucursal</label>
                            <select name="sucursal_id" x-model="formData.sucursal_id" class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500">
                                <option value="">Seleccione sede</option>
                                @foreach($sucursales as $suc)
                                    <option value="{{ $suc->id }}">{{ $suc->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Médico Especialista</label>
                            <select name="medico_id" x-model="formData.medico_id" :disabled="!medicos.length" @change="fetchDisponibilidad()" class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500">
                                <option value="">Seleccione médico</option>
                                <template x-for="medico in medicos" :key="medico.id">
                                    <option :value="medico.id" x-text="medico.nombres + ' ' + medico.apellidos"></option>
                                </template>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Motivo de la Consulta</label>
                            <select name="tipo_cita" x-model="formData.tipo_cita" required class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500">
                                <option value="PRIMERA_VEZ">Primera Vez / Evaluación</option>
                                <option value="CONTROL">Control / Revisión de Resultados</option>
                                <option value="SEGUIMIENTO">Seguimiento de Tratamiento</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="button" @click="nextStep()" :disabled="!formData.medico_id || !formData.sucursal_id || !formData.tipo_cita" class="w-full sm:w-auto bg-cyan-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-cyan-700 transition-all disabled:opacity-50">
                        Siguiente: Fecha y Hora
                    </button>
                </div>
            </div>

            <!-- PASO 2: Fecha y Hora -->
            <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" style="display:none;" class="space-y-6">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    <h2 class="text-lg font-bold text-slate-800 mb-6 flex items-center">
                        <span class="w-8 h-8 bg-cyan-100 text-cyan-600 rounded-lg flex items-center justify-center mr-3 text-sm">2</span>
                        Disponibilidad
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Seleccione Fecha</label>
                            <input type="date" name="fecha_cita" x-model="formData.fecha_cita" @change="fetchDisponibilidad()" min="{{ date('Y-m-d') }}" class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Horarios Disponibles</label>
                            <div class="grid grid-cols-3 gap-2 max-h-48 overflow-y-auto p-1">
                                <template x-for="slot in slots" :key="slot.inicio">
                                    <button type="button" @click="formData.hora = slot.inicio" 
                                            :class="formData.hora === slot.inicio ? 'bg-cyan-500 text-white' : 'bg-white text-slate-600 hover:border-cyan-500'"
                                            class="text-xs font-bold py-2 border border-slate-200 rounded-lg transition-all">
                                        <span x-text="slot.label"></span>
                                    </button>
                                </template>
                                <template x-if="slots.length === 0">
                                    <p class="col-span-3 text-center text-slate-400 text-xs py-4">No hay horarios para esta fecha</p>
                                </template>
                            </div>
                            <input type="hidden" name="hora" :value="formData.hora">
                        </div>
                    </div>
                </div>

                <div class="flex justify-between gap-4">
                    <button type="button" @click="step = 1" class="w-full sm:w-auto bg-white border border-slate-200 text-slate-600 px-8 py-3 rounded-xl font-bold">Volver</button>
                    <button type="button" @click="nextStep()" :disabled="!formData.hora" class="w-full sm:w-auto bg-cyan-600 text-white px-8 py-3 rounded-xl font-bold">Siguiente: Mis Datos</button>
                </div>
            </div>

            <!-- PASO 3: Datos del Paciente -->
            <div x-show="step === 3" x-transition:enter="transition ease-out duration-300" style="display:none;" class="space-y-6">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    <h2 class="text-lg font-bold text-slate-800 mb-6 flex items-center">
                        <span class="w-8 h-8 bg-cyan-100 text-cyan-600 rounded-lg flex items-center justify-center mr-3 text-sm">3</span>
                        Información Personal y Pago
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Tipo Documento</label>
                            <select name="documento_tipo" x-model="formData.documento_tipo" required class="w-full border-slate-200 rounded-xl" :readonly="isAutenticado">
                                <option value="DNI">DNI</option>
                                <option value="CE">Carnet Extranjería</option>
                                <option value="PAS">Pasaporte</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">N° Documento</label>
                            <div class="flex gap-2">
                                <input type="text" name="documento_numero" x-model="formData.documento_numero" required class="w-full border-slate-200 rounded-xl bg-white" :class="isAutenticado ? 'bg-slate-50 opacity-80 cursor-not-allowed' : ''" :readonly="isAutenticado" placeholder="12345678">
                                <template x-if="!isAutenticado && formData.documento_tipo === 'DNI'">
                                    <button type="button" @click="consultarDocumento()" class="bg-cyan-500 text-white px-3 rounded-xl hover:bg-cyan-600 transition-colors disabled:opacity-50" :disabled="consulting">
                                        <svg x-show="!consulting" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                        <svg x-show="consulting" style="display:none;" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    </button>
                                </template>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Nombres</label>
                            <input type="text" name="nombres" x-model="formData.nombres" required class="w-full border-slate-200 rounded-xl bg-white" :class="isAutenticado ? 'bg-slate-50 opacity-80 cursor-not-allowed' : ''" :readonly="isAutenticado">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Apellidos</label>
                            <input type="text" name="apellidos" x-model="formData.apellidos" required class="w-full border-slate-200 rounded-xl bg-white" :class="isAutenticado ? 'bg-slate-50 opacity-80 cursor-not-allowed' : ''" :readonly="isAutenticado">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Celular</label>
                            <input type="text" name="telefono" x-model="formData.telefono" required class="w-full border-slate-200 rounded-xl bg-white" :class="isAutenticado ? 'bg-slate-50 opacity-80 cursor-not-allowed' : ''" :readonly="isAutenticado">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Email</label>
                            <input type="email" name="email" x-model="formData.email" required class="w-full border-slate-200 rounded-xl bg-white" :class="isAutenticado ? 'bg-slate-50 opacity-80 cursor-not-allowed' : ''" :readonly="isAutenticado">
                            @error('email')
                                <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-between bg-cyan-50 p-4 rounded-xl border border-cyan-100 font-black text-slate-700 shadow-sm">
                        <span>Total a Pagar:</span>
                        <span class="text-xl text-cyan-700" x-text="'S/ ' + precioCita.toFixed(2)"></span>
                    </div>
                </div>

                <div class="flex justify-between gap-4">
                    <button type="button" @click="step = 2" class="w-full sm:w-auto bg-white border border-slate-200 text-slate-600 px-8 py-3 rounded-xl font-bold">Volver</button>
                    <button type="submit" class="w-full sm:w-auto bg-cyan-600 text-white px-10 py-3 rounded-xl font-black shadow-xl hover:bg-cyan-700 transform hover:-translate-y-1 transition-all">
                        PAGAR Y CONFIRMAR RESERVA
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function reservaForm() {
    return {
        step: 1,
        consulting: false,
        medicos: [],
        slots: [],
        precioCita: 0,
        isAutenticado: false,
        formData: {
            especialidad_id: '',
            medico_id: '',
            sucursal_id: '',
            tipo_cita: 'PRIMERA_VEZ',
            fecha_cita: '',
            hora: '',
            documento_tipo: 'DNI',
            documento_numero: '',
            nombres: '',
            apellidos: '',
            telefono: '',
            email: ''
        },
        async init() {
            // Leer valores iniciales desde los data-attributes del elemento
            const ds = this.$el.dataset;
            
            this.precioCita = Number(ds.precioCita || 80.00);
            this.isAutenticado = ds.isAutenticado === 'true';
            
            // Cargar datos del formulario (Prioridad: Old values > Perfil Autenticado)
            this.formData.especialidad_id = ds.oldEspecialidad || ds.selectedEspecialidad || '';
            this.formData.medico_id = ds.oldMedico || ds.selectedMedico || '';
            this.formData.sucursal_id = ds.oldSucursal || '';
            this.formData.tipo_cita = ds.oldTipoCita || 'PRIMERA_VEZ';
            this.formData.fecha_cita = ds.oldFecha || '';
            this.formData.hora = ds.oldHora || '';
            
            this.formData.documento_tipo = ds.docTipo || 'DNI';
            this.formData.documento_numero = ds.docNum || '';
            this.formData.nombres = ds.nombres || '';
            this.formData.apellidos = ds.apellidos || '';
            this.formData.telefono = ds.telefono || '';
            this.formData.email = ds.email || '';

            if (this.formData.especialidad_id) {
                await this.fetchMedicos();
            }

            if (this.formData.medico_id && this.formData.fecha_cita) {
                await this.fetchDisponibilidad();
            }

            // Si hay errores de validación, avanzar al último paso
            if (ds.hasErrors === 'true') {
                this.step = 3;
            }
        },
        async fetchMedicos() {
            if (!this.formData.especialidad_id) {
                this.medicos = [];
                this.formData.medico_id = '';
                this.slots = [];
                return;
            }
            try {
                const res = await fetch(`/api/medicos-por-especialidad?especialidad_id=${this.formData.especialidad_id}`);
                const data = await res.json();
                this.medicos = data.medicos || [];
                this.precioCita = data.precio || 80.00;
                
                const exists = this.medicos.some(m => m.id == this.formData.medico_id);
                if (!exists) {
                    this.formData.medico_id = '';
                }
                this.slots = [];
            } catch (error) {
                console.error('Error al cargar médicos:', error);
            }
        },
        async fetchDisponibilidad() {
            if (!this.formData.medico_id || !this.formData.fecha_cita) {
                this.slots = [];
                this.formData.hora = '';
                return;
            }
            try {
                const res = await fetch(`/api/disponibilidad-medico?medico_id=${this.formData.medico_id}&fecha=${this.formData.fecha_cita}`);
                this.slots = await res.json();
                // No limpiar la hora si ya viene de un "old value" y está en los slots
                if (!this.slots.some(s => s.hora === this.formData.hora)) {
                    this.formData.hora = '';
                }
            } catch (error) {
                console.error('Error al cargar disponibilidad:', error);
            }
        },
        async consultarDocumento() {
            const numero = this.formData.documento_numero;
            const tipo = this.formData.documento_tipo;

            if (!numero || numero.length !== 8) {
                alert('Por favor ingrese un DNI válido de 8 dígitos');
                return;
            }

            this.consulting = true;
            try {
                const res = await fetch(`/api/consulta-documento?tipo=${tipo}&numero=${numero}`);
                const result = await res.json();

                if (result.success) {
                    this.formData.nombres = result.data.nombres;
                    this.formData.apellidos = `${result.data.apellidoPaterno} ${result.data.apellidoMaterno}`.trim();
                } else {
                    alert(result.message || 'No se encontró información');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Ocurrió un error al consultar el documento');
            } finally {
                this.consulting = false;
            }
        },
        nextStep() {
            if (this.step === 1) {
                if (!this.formData.especialidad_id || !this.formData.sucursal_id || !this.formData.medico_id) {
                    alert('Por favor, seleccione Especialidad, Sede y Médico.');
                    return;
                }
            } else if (this.step === 2) {
                if (!this.formData.fecha_cita || !this.formData.hora) {
                    alert('Por favor, seleccione Fecha y Hora.');
                    return;
                }
            }
            if (this.step < 3) this.step++;
        }
    }
}
</script>
@endsection
