<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permiso;

class PermisosSeeder extends Seeder
{
    public function run(): void
    {
        $permisos = [
            // --- MÓDULO MAESTROS ---
            ['modulo' => 'Maestros', 'nombre' => 'Ver Personas', 'slug' => 'personas.index', 'descripcion' => 'Ver lista de Pacientes/Proveedores'],
            ['modulo' => 'Maestros', 'nombre' => 'Crear Personas', 'slug' => 'personas.create', 'descripcion' => 'Crear nuevo Paciente/Proveedor'],
            ['modulo' => 'Maestros', 'nombre' => 'Editar Personas', 'slug' => 'personas.edit', 'descripcion' => 'Editar Paciente/Proveedor'],
            ['modulo' => 'Maestros', 'nombre' => 'Eliminar Personas', 'slug' => 'personas.delete', 'descripcion' => 'Eliminar Paciente/Proveedor'],
            ['modulo' => 'Maestros', 'nombre' => 'Ver Expediente', 'slug' => 'pacientes.expediente', 'descripcion' => 'Ver Expediente/Timeline de Paciente'],
            
            ['modulo' => 'Maestros', 'nombre' => 'Ver Artículos', 'slug' => 'articulos.index', 'descripcion' => 'Ver lista de Artículos/Servicios'],
            ['modulo' => 'Maestros', 'nombre' => 'Crear Artículos', 'slug' => 'articulos.create', 'descripcion' => 'Crear nuevo Artículo'],
            ['modulo' => 'Maestros', 'nombre' => 'Editar Artículos', 'slug' => 'articulos.edit', 'descripcion' => 'Editar Artículo'],
            ['modulo' => 'Maestros', 'nombre' => 'Eliminar Artículos', 'slug' => 'articulos.delete', 'descripcion' => 'Eliminar Artículo'],

            ['modulo' => 'Maestros', 'nombre' => 'Ver Sucursales', 'slug' => 'sucursales.index', 'descripcion' => 'Ver y gestionar Sucursales'],
            ['modulo' => 'Maestros', 'nombre' => 'Crear Sucursales', 'slug' => 'sucursales.create', 'descripcion' => 'Crear Sucursales'],

            // --- MÓDULO GESTIÓN MÉDICA ---
            ['modulo' => 'Médico', 'nombre' => 'Ver Citas', 'slug' => 'citas.index', 'descripcion' => 'Ver Agenda de Citas'],
            ['modulo' => 'Médico', 'nombre' => 'Crear Citas', 'slug' => 'citas.create', 'descripcion' => 'Programar nueva Cita'],
            ['modulo' => 'Médico', 'nombre' => 'Editar Citas', 'slug' => 'citas.edit', 'descripcion' => 'Reprogramar o modificar Citas'],
            ['modulo' => 'Médico', 'nombre' => 'Eliminar Citas', 'slug' => 'citas.delete', 'descripcion' => 'Cancelar o eliminar Citas'],

            ['modulo' => 'Médico', 'nombre' => 'Ver Historias', 'slug' => 'historias-clinicas.index', 'descripcion' => 'Ver lista de Historias Clínicas'],
            ['modulo' => 'Médico', 'nombre' => 'Crear Historias', 'slug' => 'historias-clinicas.create', 'descripcion' => 'Registrar nueva Evolución Médica'],
            ['modulo' => 'Médico', 'nombre' => 'Editar Historias', 'slug' => 'historias-clinicas.edit', 'descripcion' => 'Editar Evolución Médica'],
            ['modulo' => 'Médico', 'nombre' => 'Eliminar Historias', 'slug' => 'historias-clinicas.delete', 'descripcion' => 'Eliminar Evolución Médica'],

            ['modulo' => 'Médico', 'nombre' => 'Ver Recetas', 'slug' => 'recetas.index', 'descripcion' => 'Ver y emitir Recetas Médicas'],
            ['modulo' => 'Médico', 'nombre' => 'Gestionar Laboratorio', 'slug' => 'laboratorio.index', 'descripcion' => 'Gestionar Órdenes de Laboratorio'],
            ['modulo' => 'Médico', 'nombre' => 'Gestionar Ecografías', 'slug' => 'ecografias.index', 'descripcion' => 'Gestionar Ecografías e Imágenes'],
            ['modulo' => 'Médico', 'nombre' => 'Gestionar Hospitalización', 'slug' => 'hospitalizacion.index', 'descripcion' => 'Gestionar Hospitalizaciones'],
            ['modulo' => 'Médico', 'nombre' => 'Ver Comisiones', 'slug' => 'comisiones.index', 'descripcion' => 'Ver y liquidar Comisiones Médicas'],

            // --- MÓDULO COMPRAS ---
            ['modulo' => 'Compras', 'nombre' => 'Ver Órdenes Compra', 'slug' => 'ordenes-compra.index', 'descripcion' => 'Ver Órdenes de Compra'],
            ['modulo' => 'Compras', 'nombre' => 'Crear Órdenes Compra', 'slug' => 'ordenes-compra.create', 'descripcion' => 'Crear Órdenes de Compra'],
            ['modulo' => 'Compras', 'nombre' => 'Ver Facturas Compra', 'slug' => 'compras.index', 'descripcion' => 'Ver Facturas de Compra'],
            ['modulo' => 'Compras', 'nombre' => 'Registrar Compra', 'slug' => 'compras.create', 'descripcion' => 'Registrar Compra'],
            ['modulo' => 'Compras', 'nombre' => 'Gestionar Gastos', 'slug' => 'gastos.index', 'descripcion' => 'Gestionar Gastos Operativos'],
            ['modulo' => 'Compras', 'nombre' => 'Ver Cuentas Pagar', 'slug' => 'cuentas-pagar.index', 'descripcion' => 'Ver Cuentas por Pagar'],

            // --- MÓDULO VENTAS ---
            ['modulo' => 'Ventas', 'nombre' => 'Ver Ventas', 'slug' => 'ventas.index', 'descripcion' => 'Ver lista de Ventas'],
            ['modulo' => 'Ventas', 'nombre' => 'Realizar Venta', 'slug' => 'ventas.create', 'descripcion' => 'Realizar nueva Venta (Caja)'],
            ['modulo' => 'Ventas', 'nombre' => 'Anular Venta', 'slug' => 'ventas.delete', 'descripcion' => 'Anular Ventas Realizadas'],
            ['modulo' => 'Ventas', 'nombre' => 'Descargar PDF Venta', 'slug' => 'ventas.pdf', 'descripcion' => 'Descargar Comprobantes en PDF'],
            ['modulo' => 'Ventas', 'nombre' => 'Ver Cotizaciones', 'slug' => 'cotizaciones.index', 'descripcion' => 'Gestionar Cotizaciones'],
            ['modulo' => 'Ventas', 'nombre' => 'Ver Cuentas Cobrar', 'slug' => 'cuentas-cobrar.index', 'descripcion' => 'Ver Cuentas por Cobrar'],
            ['modulo' => 'Ventas', 'nombre' => 'Ver Guías Remisión', 'slug' => 'guias.index', 'descripcion' => 'Gestionar Guías de Remisión'],

            // --- MÓDULO ALMACÉN ---
            ['modulo' => 'Almacén', 'nombre' => 'Ver Kardex', 'slug' => 'kardex.index', 'descripcion' => 'Ver Stock y Movimientos (Kardex)'],
            ['modulo' => 'Almacén', 'nombre' => 'Ajuste Manual Stock', 'slug' => 'kardex.create', 'descripcion' => 'Ajuste Manual de Stock'],
            ['modulo' => 'Almacén', 'nombre' => 'Toma Inventario', 'slug' => 'inventario-fisico.index', 'descripcion' => 'Realizar Toma de Inventario'],
            ['modulo' => 'Almacén', 'nombre' => 'Gestionar Ajustes', 'slug' => 'ajustes.index', 'descripcion' => 'Gestionar Ajustes de Almacén'],

            // --- MÓDULO CAJA Y BANCOS ---
            ['modulo' => 'Caja', 'nombre' => 'Gestionar Cajas', 'slug' => 'cajas.index', 'descripcion' => 'Gestionar Cajas Físicas'],
            ['modulo' => 'Caja', 'nombre' => 'Ver Cuentas Bancarias', 'slug' => 'cuentas-bancarias.index', 'descripcion' => 'Ver Cuentas y Entidades Bancarias'],
            ['modulo' => 'Caja', 'nombre' => 'Ver Movimientos Bancarios', 'slug' => 'movimientos-bancarios.index', 'descripcion' => 'Ver Movimientos Bancarios'],

            // --- MÓDULO SISTEMA ---
            ['modulo' => 'Sistema', 'nombre' => 'Ver Usuarios', 'slug' => 'usuarios.index', 'descripcion' => 'Ver lista de Usuarios'],
            ['modulo' => 'Sistema', 'nombre' => 'Crear Usuarios', 'slug' => 'usuarios.create', 'descripcion' => 'Crear nuevo Usuario'],
            ['modulo' => 'Sistema', 'nombre' => 'Editar Usuarios', 'slug' => 'usuarios.edit', 'descripcion' => 'Editar datos de Usuario'],
            ['modulo' => 'Sistema', 'nombre' => 'Eliminar Usuarios', 'slug' => 'usuarios.delete', 'descripcion' => 'Eliminar Usuario'],

            ['modulo' => 'Sistema', 'nombre' => 'Ver Roles', 'slug' => 'roles.index', 'descripcion' => 'Ver lista de Roles'],
            ['modulo' => 'Sistema', 'nombre' => 'Crear Roles', 'slug' => 'roles.create', 'descripcion' => 'Crear nuevo Rol'],
            ['modulo' => 'Sistema', 'nombre' => 'Editar Roles', 'slug' => 'roles.edit', 'descripcion' => 'Configurar Permisos de Rol'],
            ['modulo' => 'Sistema', 'nombre' => 'Eliminar Roles', 'slug' => 'roles.delete', 'descripcion' => 'Eliminar Rol'],

            ['modulo' => 'Sistema', 'nombre' => 'Ver Auditoría', 'slug' => 'auditoria.index', 'descripcion' => 'Ver Registros de Auditoría (Logs)'],
            ['modulo' => 'Sistema', 'nombre' => 'Configurar Empresa', 'slug' => 'parametros.index', 'descripcion' => 'Configurar Datos de la Empresa'],
            ['modulo' => 'Sistema', 'nombre' => 'Gestionar CMS', 'slug' => 'cms.index', 'descripcion' => 'Gestionar Contenido Web (CMS)'],
        ];

        foreach ($permisos as $p) {
            Permiso::updateOrCreate(['slug' => $p['slug']], $p);
        }

        $this->command->info('✅ Lista de permisos actualizada y sincronizada.');
    }
}
