<?php

namespace App\Http\Controllers\Sistema;

use App\Http\Controllers\Controller;
use App\Models\Configuracion;
use App\Models\Especialidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $especialidadesDisponibles = Especialidad::where('activo', true)->get(['id', 'nombre']);

        $config = [
            'empresa_nombre'     => Configuracion::get('empresa_nombre', ''),
            'empresa_ruc'        => Configuracion::get('empresa_ruc', ''),
            'empresa_direccion'  => Configuracion::get('empresa_direccion', ''),
            'empresa_telefono'   => Configuracion::get('empresa_telefono', ''),
            'empresa_email'      => Configuracion::get('empresa_email', ''),
            'empresa_whatsapp'   => Configuracion::get('empresa_whatsapp', ''),
            'empresa_facebook'   => Configuracion::get('empresa_facebook', ''),
            'empresa_instagram'  => Configuracion::get('empresa_instagram', ''),
            'empresa_tiktok'     => Configuracion::get('empresa_tiktok', ''),
            
            'logo_url'           => Configuracion::get('logo_url', ''),
            'login_imagen_url'   => Configuracion::get('login_imagen_url', ''),
            'hero_image_url'     => Configuracion::get('hero_image_url', ''),
            'favicon_url'        => Configuracion::get('favicon_url', ''),

            // Configuración de Landing Page
            'landing_hero_slides'        => Configuracion::get('landing_hero_slides') ?: '[]',
            'landing_servicios_titulo'    => Configuracion::get('landing_servicios_titulo', 'Excelencia en Especialidades'),
            'landing_servicios_subtitulo' => Configuracion::get('landing_servicios_subtitulo', 'Nuestros Servicios'),
            'landing_servicios_desc'      => Configuracion::get('landing_servicios_desc', 'Combinamos el mejor staff médico con tecnología de punta para ofrecerte un cuidado integral.'),
            
            'landing_medicos_titulo'      => Configuracion::get('landing_medicos_titulo', 'Nuestro Equipo Médico'),
            'landing_medicos_subtitulo'   => Configuracion::get('landing_medicos_subtitulo', 'Staff de Élite'),
            'landing_medicos_desc'        => Configuracion::get('landing_medicos_desc', 'Especialistas comprometidos con tu salud y bienestar.'),
            
            'landing_sedes_titulo'        => Configuracion::get('landing_sedes_titulo', 'Nuestras Sedes'),
            'landing_sedes_subtitulo'     => Configuracion::get('landing_sedes_subtitulo', 'Donde Encontrarnos'),
            'landing_sedes_desc'          => Configuracion::get('landing_sedes_desc', 'Contamos con múltiples puntos de atención para tu mayor comodidad.'),
            'landing_hero_marquee'       => Configuracion::get('landing_hero_marquee') ?: '[]',
            'landing_especialidades_info' => Configuracion::get('landing_especialidades_info') ?: '[]',
            'landing_medicos_info'        => Configuracion::get('landing_medicos_info') ?: '[]',
        ];

        $medicosDisponibles = \App\Models\Persona::where('tipo', 'MEDICO')
            ->where('activo', true)
            ->with('especialidades')
            ->get();

        return view('sistema.configuracion.index', compact('config', 'especialidadesDisponibles', 'medicosDisponibles'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'empresa_nombre'    => 'required|string|max:200',
            'empresa_ruc'       => 'nullable|string|max:20',
            'empresa_direccion' => 'nullable|string|max:300',
            'empresa_telefono'  => 'nullable|string|max:30',
            'empresa_email'     => 'nullable|email|max:150',
            'empresa_whatsapp'  => 'nullable|string|max:30',
            'empresa_facebook'  => 'nullable|url|max:255',
            'empresa_instagram' => 'nullable|url|max:255',
            'empresa_tiktok'    => 'nullable|url|max:255',
            
            'logo'              => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'hero_image'        => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'login_imagenes'    => 'nullable|array|max:5',
            'login_imagenes.*'  => 'image|mimes:png,jpg,jpeg,webp|max:5120',
            'favicon'           => 'nullable|image|mimes:png,ico,jpg,jpeg|max:512',
            
            // Validaciones Landing
            'landing_hero_slides' => 'nullable|string',
        ], [
            'empresa_nombre.required'   => 'El nombre de la empresa es obligatorio.',
            'logo.image'                => 'El logo debe ser una imagen válida.',
            'logo.max'                  => 'El logo no debe superar los 2MB.',
            'hero_image.image'          => 'La imagen del hero debe ser una imagen válida.',
            'hero_image.max'            => 'La imagen del hero no debe superar los 5MB.',
            'login_imagenes.max'        => 'Puedes subir un máximo de 5 imágenes para el carrusel.',
            'login_imagenes.*.image'    => 'Cada archivo del carrusel debe ser una imagen válida.',
            'login_imagenes.*.max'      => 'Ninguna imagen del carrusel debe superar los 5MB.',
            'favicon.max'               => 'El favicon no debe superar los 512KB.',
        ]);

        // Guardar campos de texto generales
        Configuracion::set('empresa_nombre',    $request->empresa_nombre);
        Configuracion::set('empresa_ruc',       $request->empresa_ruc ?? '');
        Configuracion::set('empresa_direccion', $request->empresa_direccion ?? '');
        Configuracion::set('empresa_telefono',  $request->empresa_telefono ?? '');
        Configuracion::set('empresa_email',     $request->empresa_email ?? '');
        Configuracion::set('empresa_whatsapp',  $request->empresa_whatsapp ?? '');
        Configuracion::set('empresa_facebook',  $request->empresa_facebook ?? '');
        Configuracion::set('empresa_instagram', $request->empresa_instagram ?? '');
        Configuracion::set('empresa_tiktok',    $request->empresa_tiktok ?? '');

        // Guardar campos de Landing Page
        if ($request->has('landing_hero_slides')) {
            Configuracion::set('landing_hero_slides', $request->landing_hero_slides);
        }
        Configuracion::set('landing_servicios_titulo',    $request->landing_servicios_titulo ?? '');
        Configuracion::set('landing_servicios_subtitulo', $request->landing_servicios_subtitulo ?? '');
        Configuracion::set('landing_servicios_desc',      $request->landing_servicios_desc ?? '');
        
        Configuracion::set('landing_medicos_titulo',      $request->landing_medicos_titulo ?? '');
        Configuracion::set('landing_medicos_subtitulo',   $request->landing_medicos_subtitulo ?? '');
        Configuracion::set('landing_medicos_desc',        $request->landing_medicos_desc ?? '');
        
        Configuracion::set('landing_sedes_titulo',        $request->landing_sedes_titulo ?? '');
        Configuracion::set('landing_sedes_subtitulo',     $request->landing_sedes_subtitulo ?? '');
        Configuracion::set('landing_sedes_desc',          $request->landing_sedes_desc ?? '');
        
        if ($request->has('landing_hero_marquee')) {
            Configuracion::set('landing_hero_marquee', $request->landing_hero_marquee);
        }

        if ($request->has('landing_especialidades_info')) {
            $especialidades = json_decode($request->landing_especialidades_info, true) ?: [];
            
            foreach ($especialidades as &$esp) {
                $id = $esp['id'];
                $fileKey = 'esp_img_' . $id;

                if ($request->hasFile($fileKey) && $request->file($fileKey)->isValid()) {
                    $file = $request->file($fileKey);
                    
                    // Eliminar imagen anterior si existía para ahorrar espacio (Producción)
                    if (!empty($esp['imagen_path']) && Storage::disk('public')->exists($esp['imagen_path'])) {
                        Storage::disk('public')->delete($esp['imagen_path']);
                    }

                    // Generar nombre único y seguro
                    $extension = strtolower($file->getClientOriginalExtension() ?: ($file->guessExtension() ?? 'png'));
                    $nombreArchivo = 'especialidad_' . $id . '_' . time() . '_' . uniqid() . '.' . $extension;
                    
                    // Asegurar directorio
                    $directorio = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'configuracion');
                    if (!is_dir($directorio)) {
                        mkdir($directorio, 0755, true);
                    }

                    // Guardar físicamente
                    $file->move($directorio, $nombreArchivo);
                    
                    // Actualizar datos en el JSON
                    $esp['imagen_path'] = 'configuracion/' . $nombreArchivo;
                    $esp['imagen_url'] = Storage::url($esp['imagen_path']);
                }
            }

            Configuracion::set('landing_especialidades_info', json_encode($especialidades));
        }

        if ($request->has('landing_medicos_info')) {
            $medicos = json_decode($request->landing_medicos_info, true) ?: [];
            
            foreach ($medicos as &$med) {
                $id = $med['id'];
                $fileKey = 'medico_foto_' . $id;

                if ($request->hasFile($fileKey) && $request->file($fileKey)->isValid()) {
                    $file = $request->file($fileKey);
                    
                    // Eliminar imagen anterior si existía
                    if (!empty($med['foto_path']) && Storage::disk('public')->exists($med['foto_path'])) {
                        Storage::disk('public')->delete($med['foto_path']);
                    }

                    $extension = strtolower($file->getClientOriginalExtension() ?: ($file->guessExtension() ?? 'png'));
                    $nombreArchivo = 'medico_web_' . $id . '_' . time() . '_' . uniqid() . '.' . $extension;
                    
                    $directorio = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'configuracion');
                    if (!is_dir($directorio)) mkdir($directorio, 0755, true);

                    $file->move($directorio, $nombreArchivo);
                    
                    $med['foto_path'] = 'configuracion/' . $nombreArchivo;
                    $med['foto_url'] = Storage::url($med['foto_path']);
                }
            }

            Configuracion::set('landing_medicos_info', json_encode($medicos));
        }

        // Subir Logo
        if ($request->hasFile('logo') && $request->file('logo')->isValid()) {
            $this->guardarImagen($request->file('logo'), 'logo', 'logo');
        }

        // Subir Imagen Hero
        if ($request->hasFile('hero_image') && $request->file('hero_image')->isValid()) {
            $this->guardarImagen($request->file('hero_image'), 'hero_image', 'hero');
        }

        // Subir Múltiples Imágenes de Login (Carrusel)
        if ($request->hasFile('login_imagenes')) {
            $rutasExistentes = json_decode(Configuracion::get('login_imagenes_locales', '[]'), true) ?: [];
            $urlsExistentes = json_decode(Configuracion::get('login_imagenes_urls', '[]'), true) ?: [];

            foreach ($request->file('login_imagenes') as $file) {
                if ($file->isValid() && count($urlsExistentes) < 5) {
                    $extension = $file->getClientOriginalExtension() ?: ($file->guessExtension() ?? 'jpg');
                    $nombreArchivo = 'login_carousel_' . time() . '_' . uniqid() . '.' . strtolower($extension);
                    $directorio = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'configuracion');
                    
                    if (!is_dir($directorio)) {
                        mkdir($directorio, 0755, true);
                    }
                    $file->move($directorio, $nombreArchivo);

                    $rutaRelativa = 'configuracion/' . $nombreArchivo;
                    $rutasExistentes[] = $rutaRelativa;
                    $urlsExistentes[] = Storage::url($rutaRelativa);
                }
            }

            Configuracion::set('login_imagenes_locales', json_encode($rutasExistentes));
            Configuracion::set('login_imagenes_urls', json_encode($urlsExistentes));
        }

        // Subir Favicon
        if ($request->hasFile('favicon') && $request->file('favicon')->isValid()) {
            $this->guardarImagen($request->file('favicon'), 'favicon', 'favicon');
        }

        return redirect()->route('configuracion.index')
            ->with('success', '¡Configuración guardada correctamente!');
    }

    /**
     * Sube un archivo al disco public usando move() directo (más confiable en Windows).
     */
    private function guardarImagen($file, string $claveBase, string $prefijo): void
    {
        // Eliminar archivo anterior si existe
        $rutaAnterior = Configuracion::get($claveBase . '_path', '');
        if (!empty($rutaAnterior) && Storage::disk('public')->exists($rutaAnterior)) {
            Storage::disk('public')->delete($rutaAnterior);
        }

        // Obtener extensión
        $extension = $file->getClientOriginalExtension();
        if (empty($extension)) {
            $extension = $file->guessExtension() ?? 'png';
        }
        $extension = strtolower($extension);

        // Nombre único para el archivo
        $nombreArchivo = $prefijo . '_' . time() . '_' . uniqid() . '.' . $extension;

        // Directorio destino físico
        $directorio = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'configuracion');
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        // Mover el archivo usando move() nativo de Symfony (más confiable en Windows)
        $file->move($directorio, $nombreArchivo);

        // Ruta relativa dentro del disco public
        $rutaRelativa = 'configuracion/' . $nombreArchivo;
        Configuracion::set($claveBase . '_path', $rutaRelativa);
        Configuracion::set($claveBase . '_url', Storage::url($rutaRelativa));
    }

    public function deleteLogo()
    {
        $path = Configuracion::get('logo_path', '');
        if (!empty($path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        Configuracion::set('logo_path', '');
        Configuracion::set('logo_url', '');
        return back()->with('success', 'Logo eliminado correctamente.');
    }

    public function deleteHeroImagen()
    {
        $path = Configuracion::get('hero_image_path', '');
        if (!empty($path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        Configuracion::set('hero_image_path', '');
        Configuracion::set('hero_image_url', '');
        return back()->with('success', 'Imagen del hero eliminada correctamente.');
    }

    public function deleteLoginImagen()
    {
        $path = Configuracion::get('login_imagen_path', '');
        if (!empty($path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        Configuracion::set('login_imagen_path', '');
        Configuracion::set('login_imagen_url', '');
        return back()->with('success', 'Imagen antigua de login eliminada.');
    }

    public function deleteLoginImagenIndex($index)
    {
        $rutas = json_decode(Configuracion::get('login_imagenes_locales', '[]'), true) ?: [];
        $urls = json_decode(Configuracion::get('login_imagenes_urls', '[]'), true) ?: [];

        if (isset($rutas[$index])) {
            if (Storage::disk('public')->exists($rutas[$index])) {
                Storage::disk('public')->delete($rutas[$index]);
            }
            unset($rutas[$index]);
            unset($urls[$index]);

            Configuracion::set('login_imagenes_locales', json_encode(array_values($rutas)));
            Configuracion::set('login_imagenes_urls', json_encode(array_values($urls)));
        }

        return back()->with('success', 'Imagen eliminada del carrusel correctamente.');
    }
}
