<?php

namespace App\Http\Controllers;

use App\Models\Especialidad;
use App\Models\Persona;
use App\Models\Sucursal;
use App\Models\Configuracion;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Obtener especialidades enriquecidas de la configuración
        $especialidadesConfig = json_decode(Configuracion::get('landing_especialidades_info', '[]'), true);
        
        if (!empty($especialidadesConfig)) {
            $ids = array_column($especialidadesConfig, 'id');
            // Mantener el orden que eligió el usuario
            $especialidadesBase = Especialidad::whereIn('id', $ids)->get()->keyBy('id');
            
            $especialidades = collect($especialidadesConfig)->map(function($item) use ($especialidadesBase) {
                $base = $especialidadesBase->get($item['id']);
                if (!$base) return null;
                
                return (object)[
                    'id' => $base->id,
                    'nombre' => $item['titulo_alt'] ?: $base->nombre,
                    'descripcion' => $item['desc_alt'] ?: $base->descripcion,
                    'procedimientos' => $item['procedimientos'],
                    'preparacion' => $item['preparacion'],
                    'horario' => $item['horario'],
                    'etiqueta' => $item['etiqueta'],
                    'imagen_url' => $item['imagen_url'] ?? null,
                    'precio' => $item['precio'] ?? null,
                ];
            })->filter();
        } else {
            // Comportamiento por defecto si no hay configuración
            $especialidades = Especialidad::where('activo', true)->take(8)->get()->map(function($base) {
                return (object)[
                    'id' => $base->id,
                    'nombre' => $base->nombre,
                    'descripcion' => $base->descripcion,
                    'procedimientos' => '',
                    'preparacion' => '',
                    'horario' => 'Lunes a Sábado: 8:00 AM - 8:00 PM',
                    'etiqueta' => 'Servicio Premium',
                ];
            });
        }
        
        // Obtener médicos enriquecidos de la configuración
        $medicosConfig = json_decode(Configuracion::get('landing_medicos_info', '[]'), true);
        
        if (!empty($medicosConfig)) {
            $medIds = array_column($medicosConfig, 'id');
            $medicosBase = Persona::whereIn('id', $medIds)
                ->with(['especialidades' => function($query) {
                    $query->where('medico_especialidades.activo', true);
                }])
                ->get()
                ->keyBy('id');

            $medicos = collect($medicosConfig)->map(function($item) use ($medicosBase) {
                $base = $medicosBase->get($item['id']);
                if (!$base) return null;

                $especialidad = $base->especialidades->first();
                
                return (object)[
                    'id'           => $base->id,
                    'nombre'       => $base->nombre_completo,
                    'especialidad' => $especialidad ? $especialidad->nombre : 'Médico General',
                    'cmp'          => !empty($item['cmp_web']) ? $item['cmp_web'] : $base->documento_numero,
                    'rating'       => $item['rating'] ?? '4.9',
                    'colegiado'    => $item['colegiado'] ?? true,
                    'slogan'       => $item['slogan'] ?? '',
                    'biografia'    => $item['biografia'] ?? '',
                    'estudios'     => $item['estudios'] ?? '',
                    'foto'         => $item['foto_url'] ?? 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?q=80&w=800&auto=format&fit=crop',
                ];
            })->filter();
        } else {
            // Obtenemos médicos por defecto si no hay configuración
            $medicos = Persona::where('tipo', 'MEDICO')
                ->where('activo', true)
                ->with(['especialidades' => function($query) {
                    $query->where('medico_especialidades.activo', true);
                }])
                ->take(8)
                ->get()
                ->map(function($base) {
                    return (object)[
                        'id'           => $base->id,
                        'nombre'       => $base->nombre_completo,
                        'especialidad' => $base->especialidades->first()->nombre ?? 'Médico General',
                        'cmp'          => $base->documento_numero,
                        'slogan'       => 'Especialista comprometido con tu salud.',
                        'biografia'    => 'Biografía en actualización.',
                        'estudios'     => 'Estudios en actualización.',
                        'foto'         => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?q=80&w=800&auto=format&fit=crop',
                        'social'       => ['linkedin' => '', 'instagram' => '', 'facebook' => ''],
                    ];
                });
        }

        $sucursales = Sucursal::all();

        // Datos de configuración
        $config = [
            'nombre' => Configuracion::get('empresa_nombre', 'Clínica Morconsul'),
            'telefono' => Configuracion::get('empresa_telefono', '(01) 123-4567'),
            'email' => Configuracion::get('empresa_email', 'contacto@morconsul.com'),
            'direccion' => Configuracion::get('empresa_direccion', 'Av. Principal 123, Lima'),
            'ruc' => Configuracion::get('empresa_ruc', '12345678901'),
            
            'whatsapp' => Configuracion::get('empresa_whatsapp', ''),
            'facebook' => Configuracion::get('empresa_facebook', ''),
            'instagram' => Configuracion::get('empresa_instagram', ''),
            'tiktok' => Configuracion::get('empresa_tiktok', ''),
            
            'logo' => Configuracion::get('logo_path'),
            'hero_image' => Configuracion::get('hero_image_url'),

            // Nuevos campos dinámicos de la Landing
            'hero_slides'        => json_decode(Configuracion::get('landing_hero_slides', '[]'), true),
            'servicios_titulo'    => Configuracion::get('landing_servicios_titulo', 'Excelencia en Especialidades'),
            'servicios_subtitulo' => Configuracion::get('landing_servicios_subtitulo', 'Nuestros Servicios'),
            'servicios_desc'      => Configuracion::get('landing_servicios_desc', 'Combinamos el mejor staff médico con tecnología de punta para ofrecerte un cuidado integral.'),
            
            'medicos_titulo'      => Configuracion::get('landing_medicos_titulo', 'Nuestro Equipo Médico'),
            'medicos_subtitulo'   => Configuracion::get('landing_medicos_subtitulo', 'Staff de Élite'),
            'medicos_desc'        => Configuracion::get('landing_medicos_desc', 'Especialistas comprometidos con tu salud y bienestar.'),
            
            'sedes_titulo'        => Configuracion::get('landing_sedes_titulo', 'Nuestras Sedes'),
            'sedes_subtitulo'     => Configuracion::get('landing_sedes_subtitulo', 'Donde Encontrarnos'),
            'sedes_desc'          => Configuracion::get('landing_sedes_desc', 'Contamos con múltiples puntos de atención para tu mayor comodidad.'),
            'marquee'            => json_decode(Configuracion::get('landing_hero_marquee', '[]'), true),
            ];

            // Si no hay mensajes en el cintillo, usamos los por defecto
            if (empty($config['marquee'])) {
            $config['marquee'] = [
                ['type' => 'promo', 'text' => '50% de Descuento en Chequeo Preventivo'],
                ['type' => 'salud', 'text' => 'Vacunación contra Influenza Activa'],
                ['type' => 'exito', 'text' => '+5,000 Pacientes Atendidos con Excelencia'],
            ];
            }

            // Si no hay slides configurados, usamos los valores por defecto históricos
        if (empty($config['hero_slides'])) {
            $config['hero_slides'] = [
                [ 
                    'pre' => 'Atención Médica de Calidad',
                    'main' => 'Tu Salud es Nuestra', 
                    'highlight' => 'Mayor Prioridad', 
                    'desc' => 'En ' . $config['nombre'] . ', combinamos tecnología de vanguardia con un equipo médico humano para brindarte la mejor atención.' 
                ],
                [ 
                    'pre' => 'Tecnología Médica Avanzada',
                    'main' => 'Diagnósticos de', 
                    'highlight' => 'Alta Precisión', 
                    'desc' => 'Contamos con especialistas de primer nivel y equipos de última generación para garantizar tratamientos efectivos.' 
                ],
                [ 
                    'pre' => 'Cercanía y Confianza',
                    'main' => 'Comprometidos con', 
                    'highlight' => 'tu Bienestar', 
                    'desc' => 'Brindamos un servicio cálido y humano en todas nuestras sedes para que te sientas en las mejores manos.' 
                ]
            ];
        }

        return view('landing.index', compact('especialidades', 'medicos', 'sucursales', 'config'));
    }

    public function staff()
    {
        // Obtener médicos enriquecidos de la configuración para cruzar datos
        $medicosConfig = collect(json_decode(Configuracion::get('landing_medicos_info', '[]'), true))->keyBy('id');

        // Obtenemos todos los médicos con paginación
        $medicosBase = Persona::where('tipo', 'MEDICO')
            ->where('activo', true)
            ->with(['especialidades' => function($query) {
                $query->where('medico_especialidades.activo', true);
            }])
            ->paginate(12);

        // Enriquecer la colección paginada
        $medicosBase->getCollection()->transform(function($base) use ($medicosConfig) {
            $configItem = $medicosConfig->get($base->id);
            $especialidad = $base->especialidades->first();
            
            return (object)[
                'id'           => $base->id,
                'nombre'       => $base->nombre_completo,
                'especialidad' => $especialidad ? $especialidad->nombre : 'Médico General',
                'cmp'          => !empty($configItem['cmp_web']) ? $configItem['cmp_web'] : $base->documento_numero,
                'rating'       => $configItem['rating'] ?? '4.9',
                'colegiado'    => $configItem['colegiado'] ?? true,
                'slogan'       => $configItem['slogan'] ?? 'Especialista comprometido con tu salud.',
                'biografia'    => $configItem['biografia'] ?? 'Biografía en actualización.',
                'estudios'     => $configItem['estudios'] ?? 'Estudios en actualización.',
                'foto'         => $configItem['foto_url'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($base->nombre_completo) . '&background=06b6d4&color=fff&size=512',
            ];
        });

        $config = [
            'nombre' => Configuracion::get('empresa_nombre', 'Clínica Morconsul'),
            'telefono' => Configuracion::get('empresa_telefono', '(01) 123-4567'),
            'email' => Configuracion::get('empresa_email', 'contacto@morconsul.com'),
            'direccion' => Configuracion::get('empresa_direccion', 'Av. Principal 123, Lima'),
            'ruc' => Configuracion::get('empresa_ruc', '12345678901'),
            'whatsapp' => Configuracion::get('empresa_whatsapp', ''),
            'facebook' => Configuracion::get('empresa_facebook', ''),
            'instagram' => Configuracion::get('empresa_instagram', ''),
            'tiktok' => Configuracion::get('empresa_tiktok', ''),
            'logo' => Configuracion::get('logo_path'),
        ];

        return view('landing.staff', ['medicos' => $medicosBase, 'config' => $config]);
    }
}
