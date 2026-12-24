<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Página') }}: {{ $pagina->titulo }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl p-0 border border-gray-100">
                <!-- Header del Panel de Edición -->
                <div class="bg-gradient-to-r from-primary to-primary-dark p-6 text-white">
                    <h3 class="text-lg font-bold">Panel de Edición Profesional</h3>
                    <p class="text-white/80 text-sm">Gestiona el contenido de tu página con herramientas avanzadas</p>
                </div>

                <div class="p-8">
                    <form id="cms-form" action="{{ route('cms.update', $pagina->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="md:col-span-2">
                                <x-input-label for="titulo" :value="__('Título de la Página')" class="text-gray-700 font-bold mb-2" />
                                <x-text-input id="titulo" class="block w-full bg-gray-50 border-gray-200 focus:bg-white transition-all duration-300" type="text" name="titulo" :value="old('titulo', $pagina->titulo)" required autofocus />
                                <x-input-error :messages="$errors->get('titulo')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="estado" :value="__('Estado de Publicación')" class="text-gray-700 font-bold mb-2" />
                                <select id="estado" name="estado" class="block w-full border-gray-200 bg-gray-50 focus:bg-white focus:border-primary focus:ring-primary rounded-lg shadow-sm transition-all duration-300">
                                    <option value="BORRADOR" {{ old('estado', $pagina->estado) == 'BORRADOR' ? 'selected' : '' }}>📝 BORRADOR</option>
                                    <option value="PUBLICADO" {{ old('estado', $pagina->estado) == 'PUBLICADO' ? 'selected' : '' }}>🌐 PUBLICADO</option>
                                    <option value="OCULTO" {{ old('estado', $pagina->estado) == 'OCULTO' ? 'selected' : '' }}>🔒 OCULTO</option>
                                </select>
                                <x-input-error :messages="$errors->get('estado')" class="mt-2" />
                            </div>
                        </div>

                        <div class="mb-8">
                            <x-input-label for="contenido" :value="__('Contenido Enriquecido')" class="text-gray-700 font-bold mb-3" />
                            
                            <!-- Estilos para CKEditor -->
                            <style>
                                .ck-editor__editable_inline {
                                    min-height: 500px;
                                    padding: 2rem !important;
                                    font-size: 1.1rem;
                                    line-height: 1.6;
                                }
                                /* Asegurar diferencia de tamaños de títulos dentro del editor */
                                .ck-content h1 { font-size: 2.5rem !important; font-weight: bold; margin-bottom: 1rem; }
                                .ck-content h2 { font-size: 2rem !important; font-weight: bold; margin-bottom: 0.8rem; }
                                .ck-content h3 { font-size: 1.5rem !important; font-weight: bold; margin-bottom: 0.6rem; }
                                .ck-content p { font-size: 1.1rem !important; margin-bottom: 1rem; }

                                .ck.ck-editor__main>.ck-editor__editable:not(.ck-focused) {
                                    border-color: #e5e7eb;
                                }
                                .ck.ck-editor__main>.ck-editor__editable.ck-focused {
                                    border-color: var(--primary-color);
                                    box-shadow: 0 0 0 4px rgba(var(--primary-color-rgb, 14, 165, 233), 0.1);
                                }
                                .ck.ck-toolbar {
                                    border-top-left-radius: 0.75rem !important;
                                    border-top-right-radius: 0.75rem !important;
                                    background: #f9fafb !important;
                                    border-color: #e5e7eb !important;
                                    padding: 0.5rem !important;
                                }
                                .ck.ck-content {
                                    border-bottom-left-radius: 0.75rem !important;
                                    border-bottom-right-radius: 0.75rem !important;
                                    border-color: #e5e7eb !important;
                                }
                                /* Ajuste para imágenes con redimensionamiento */
                                .ck-content .image {
                                    display: block;
                                    margin: 1em auto;
                                }
                            </style>

                            <!-- Contenedor del Editor -->
                            <div id="editor">{!! old('contenido', $pagina->contenido) !!}</div>
                            <!-- Campo oculto para enviar el HTML -->
                            <input type="hidden" name="contenido" id="contenido">
                            <x-input-error :messages="$errors->get('contenido')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between mt-10 pt-6 border-t border-gray-100">
                            <div class="text-xs text-gray-400">
                                <i class="fas fa-info-circle mr-1"></i> El contenido se guarda automáticamente en el servidor al confirmar.
                            </div>
                            <div class="flex items-center gap-4">
                                <a href="{{ route('cms.index') }}" class="px-6 py-2.5 text-sm font-bold text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-xl transition-all">
                                    Cancelar
                                </a>
                                <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-bold py-2.5 px-8 rounded-xl shadow-lg shadow-primary/20 transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                                    <i class="fas fa-save mr-2"></i> Actualizar Cambios
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script de CKEditor 5 y Traducción -->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/translations/es.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'), {
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', 'underline', 'strikethrough', 'link', 'bulletedList', 'numberedList', 'todoList', '|',
                        'alignment', 'outdent', 'indent', '|',
                        'fontSize', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                        'imageInsert', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|',
                        'undo', 'redo', 'removeFormat'
                    ],
                    shouldNotGroupWhenFull: true
                },
                language: 'es',
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Párrafo', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Título 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Título 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Título 3', class: 'ck-heading_heading3' }
                    ]
                },
                fontSize: {
                    options: [
                        'tiny', 'small', 'default', 'big', 'huge'
                    ]
                },
                image: {
                    toolbar: [
                        'imageTextAlternative', 'toggleImageCaption', 'imageStyle:inline', 'imageStyle:block', 'imageStyle:side', '|',
                        'resizeImage'
                    ],
                    insert: {
                        type: 'auto'
                    }
                },
                table: {
                    contentToolbar: [
                        'tableColumn', 'tableRow', 'mergeTableCells', 'tableCellProperties', 'tableProperties'
                    ]
                }
            })
            .then(editor => {
                window.editor = editor;
                
                // Al enviar el formulario
                const form = document.querySelector('#cms-form');
                form.addEventListener('submit', function(e) {
                    const contenidoInput = document.querySelector('#contenido');
                    contenidoInput.value = editor.getData();
                    
                    if (editor.getData().trim().length === 0) {
                        e.preventDefault();
                        alert('Por favor, escribe algún contenido para la página.');
                    }
                });
            })
            .catch(error => {
                console.error(error);
            });
    </script>

</x-app-layout>
