{{-- Scripts y Lógica de Configuración Unificada --}}
<script>
function configManager() {
    return {
        tab: localStorage.getItem('landing_active_tab') || 'empresa', 
        subtab: localStorage.getItem('landing_active_subtab') || 'hero',
        selectedId: '',
        
        init() {
            this.$watch('tab', value => localStorage.setItem('landing_active_tab', value));
            this.$watch('subtab', value => localStorage.setItem('landing_active_subtab', value));
        },

        // Estado del Modal de Edición
        showModal: false,
        editingId: null,
        previewUrls: {}, // Almacén temporal de previsualizaciones
        
        // Inicialización robusta de datos (maneja strings JSON o arrays PHP)
        slides: (() => {
            let data = <?php echo Js::from($config['landing_hero_slides']); ?>;
            if (typeof data === 'string') { try { data = JSON.parse(data); } catch(e) { data = []; } }
            return Array.isArray(data) ? data : [];
        })(),
        
        marquee: (() => {
            let data = <?php echo Js::from($config['landing_hero_marquee']); ?>;
            if (typeof data === 'string') { try { data = JSON.parse(data); } catch(e) { data = []; } }
            return Array.isArray(data) ? data : [];
        })(),
        
        especialidadesInfo: (() => {
            let data = <?php echo Js::from($config['landing_especialidades_info']); ?>;
            if (typeof data === 'string' && data.trim() !== '') {
                try { data = JSON.parse(data); } catch(e) { data = []; }
            }
            return Array.isArray(data) ? data : [];
        })(),
        
        medicosInfo: (() => {
            let data = <?php echo Js::from($config['landing_medicos_info']); ?>;
            if (typeof data === 'string' && data.trim() !== '') {
                try { data = JSON.parse(data); } catch(e) { data = []; }
            }
            return Array.isArray(data) ? data : [];
        })(),
        
        especialidadesDisponibles: <?php echo Js::from($especialidadesDisponibles); ?>,
        
        // Métodos de Slides
        addSlide() { this.slides.push({ pre: '', main: '', highlight: '', desc: '' }); },
        removeSlide(index) { this.slides.splice(index, 1); },
        
        // Métodos de Marquee (Cintillo)
        addMarquee() { this.marquee.push({ type: 'promo', text: '' }); },
        removeMarquee(index) { this.marquee.splice(index, 1); },

        // Gestión de Especialidades
        toggleEspecialidad(id, nombre) {
            const index = this.especialidadesInfo.findIndex(e => e.id == id);
            
            if (index === -1) {
                this.especialidadesInfo.push({
                    id: id,
                    nombre: nombre,
                    titulo_alt: '',
                    desc_alt: '',
                    procedimientos: '',
                    preparacion: '',
                    horario: 'Atención: Lunes a Sábado',
                    etiqueta: 'Servicio Destacado'
                });
            } else {
                if (confirm('¿Quitar esta especialidad de la landing page? Se perderán los detalles personalizados editados.')) {
                    this.especialidadesInfo.splice(index, 1);
                    if (this.editingId == id) this.closeEdit();
                }
            }
        },

        isEspecialidadActiva(id) {
            return this.especialidadesInfo.some(e => e.id == id);
        },

        // Métodos del Modal de Edición
        openEdit(id) {
            this.editingId = id;
            this.showModal = true;
            
            // Normalizar procedimientos: de String a Array para el nuevo sistema por ítems
            const esp = this.currentEditing;
            if (typeof esp.procedimientos === 'string') {
                if (esp.procedimientos.trim() === '') {
                    esp.procedimientos = [];
                } else {
                    // Convertir saltos de línea en ítems individuales para no perder datos viejos
                    esp.procedimientos = esp.procedimientos.split('\n').map(p => p.trim()).filter(p => p !== '');
                }
            } else if (!Array.isArray(esp.procedimientos)) {
                esp.procedimientos = [];
            }

            // Bloquear scroll del body
            document.body.style.overflow = 'hidden';
        },

        closeEdit() {
            this.showModal = false;
            this.editingId = null;
            // Restaurar scroll
            document.body.style.overflow = 'auto';
        },

        addProcedimiento(id) {
            const esp = this.especialidadesInfo.find(e => e.id == id);
            if (esp) {
                if (!Array.isArray(esp.procedimientos)) esp.procedimientos = [];
                esp.procedimientos.push('');
            }
        },

        removeProcedimiento(id, index) {
            const esp = this.especialidadesInfo.find(e => e.id == id);
            if (esp && Array.isArray(esp.procedimientos)) {
                esp.procedimientos.splice(index, 1);
            }
        },

        get currentEditing() {
            if (!this.editingId) return {};
            return this.especialidadesInfo.find(e => e.id == this.editingId) || {};
        },

        // Estado del Modal de Médicos (Independiente)
        showModalMed: false,
        editingIdMed: null,

        // Gestión de Médicos
        toggleMedico(id, nombre) {
            const index = this.medicosInfo.findIndex(m => m.id == id);
            if (index === -1) {
                this.medicosInfo.push({
                    id: id,
                    nombre: nombre,
                    slogan: '',
                    biografia: 'Especialista comprometido con brindar una atención personalizada y humana.',
                    estudios: 'Formación profesional avanzada.',
                    cmp_web: '',
                    rating: '4.9',
                    colegiado: true,
                    foto_url: null
                });
            } else {
                if (confirm('¿Quitar a este médico de la web? Se perderán los datos personalizados.')) {
                    this.medicosInfo.splice(index, 1);
                }
            }
        },

        isMedicoActivo(id) {
            return this.medicosInfo.some(m => m.id == id);
        },

        openMedEdit(id) {
            this.editingIdMed = id;
            this.showModalMed = true;
            document.body.style.overflow = 'hidden';
        },

        closeMedEdit() {
            this.showModalMed = false;
            this.editingIdMed = null;
            document.body.style.overflow = 'auto';
        },

        get currentEditingMedico() {
            if (!this.editingIdMed) return { social: {} };
            return this.medicosInfo.find(m => m.id == this.editingIdMed) || { social: {} };
        },

        // Vista previa de imagen de especialidad (Temporal)
        previewEspecialidadImage(event, id) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                this.previewUrls[id] = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }
}

function previewImage(input, previewId, placeholderId, filenameId) {
    const file = input.files[0];
    const preview = document.getElementById(previewId);
    const placeholder = document.getElementById(placeholderId);
    const filenameEl = document.getElementById(filenameId);

    if (filenameEl && file) {
        const size = (file.size / 1024).toFixed(1);
        filenameEl.textContent = '📎 ' + file.name + ' (' + size + ' KB)';
    }

    if (file && preview) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
}

document.addEventListener('submit', (e) => {
    const btn = document.getElementById('btn-guardar');
    if (btn && e.target.closest('form')) {
        btn.innerHTML = `
            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            Guardando...
        `;
    }
});
</script>

{{-- Formularios Ocultos --}}
<form id="form-delete-logo" action="{{ route('configuracion.delete-logo') }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
<form id="form-delete-hero" action="{{ route('configuracion.delete-hero-imagen') }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
<form id="form-delete-login" action="{{ route('configuracion.delete-login-imagen') }}" method="POST" class="hidden">@csrf @method('DELETE')</form>

@php
    $carruselUrls = json_decode(App\Models\Configuracion::get('login_imagenes_urls', '[]'), true) ?: [];
@endphp
@foreach($carruselUrls as $index => $url)
    <form id="form-delete-carrusel-{{ $index }}" action="{{ route('configuracion.delete-login-imagen-index', $index) }}" method="POST" class="hidden">
        @csrf @method('DELETE')
    </form>
@endforeach
