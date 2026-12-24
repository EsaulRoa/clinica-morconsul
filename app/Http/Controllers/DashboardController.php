<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Persona;
use App\Models\Venta;
use App\Models\Stock;
use App\Models\RecetaMedica;
use App\Models\SolicitudLaboratorio;
use App\Models\SolicitudEcografia;
use App\Models\Caja;
use App\Models\LibroReclamacion;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Prioridad: Super Admin (Debe ver el panel global)
        if ($user->hasRole('admin')) {
            return $this->adminDashboard($user);
        }

        // 2. Prioridad: Paciente (Rol estructural externo)
        if ($user->hasRole('paciente')) {
            return $this->pacienteDashboard($user);
        }

        // 3. Prioridad Dinámica: Gestión Clínica (Médicos)
        if ($user->can('historias.index')) {
            return $this->medicoDashboard($user);
        }

        // 4. Prioridad Dinámica: Gestión de Citas y Recepción
        if ($user->can('citas.create') || $user->can('citas.index')) {
            return $this->recepcionistaDashboard($user);
        }

        // 5. Prioridad Dinámica: Ventas y Cobranza
        if ($user->can('ventas.create')) {
            return $this->vendedorDashboard($user);
        }

        // Default: Volver al Administrador por si acaso
        return $this->adminDashboard($user);
    }

    private function medicoDashboard($user)
    {
        $hoy = Carbon::today();
        $medicoId = $user->persona_id;

        $citasHoy = Cita::whereDate('fecha_cita', $hoy)
            ->when($medicoId, fn($q) => $q->where('medico_id', $medicoId))
            ->count();

        $citasPendientes = Cita::whereDate('fecha_cita', '>=', $hoy)
            ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA', 'PRESENTE', 'PENDIENTE_PAGO'])
            ->when($medicoId, fn($q) => $q->where('medico_id', $medicoId))
            ->count();

        $atendidosHoy = Cita::whereDate('fecha_cita', $hoy)
            ->where('estado', 'ATENDIDA')
            ->when($medicoId, fn($q) => $q->where('medico_id', $medicoId))
            ->count();

        $proximaCita = Cita::whereDate('fecha_cita', $hoy)
            ->where('hora_inicio', '>=', now()->format('H:i:s'))
            ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA', 'PRESENTE', 'PENDIENTE_PAGO'])
            ->when($medicoId, fn($q) => $q->where('medico_id', $medicoId))
            ->with(['paciente' => fn($q) => $q->withTrashed(), 'especialidad'])
            ->orderBy('hora_inicio')
            ->first();

        $citasDelDia = Cita::whereDate('fecha_cita', $hoy)
            ->when($medicoId, fn($q) => $q->where('medico_id', $medicoId))
            ->with(['paciente' => fn($q) => $q->withTrashed(), 'especialidad'])
            ->orderBy('hora_inicio')
            ->get();

        $ultimasRecetas = RecetaMedica::with(['paciente' => fn($q) => $q->withTrashed()])
            ->when($medicoId, fn($q) => $q->where('medico_id', $medicoId))
            ->latest()
            ->limit(5)
            ->get();

        $labsPendientes = SolicitudLaboratorio::with('paciente')
            ->when($medicoId, fn($q) => $q->where('medico_solicitante_id', $medicoId))
            ->where('estado', 'PENDIENTE')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboards.medico', compact(
            'citasHoy', 'citasPendientes', 'atendidosHoy',
            'proximaCita', 'citasDelDia', 'ultimasRecetas', 'labsPendientes'
        ));
    }

    private function pacienteDashboard($user)
    {
        $hoy = Carbon::today();
        $pacienteId = session('active_patient_id', $user->persona_id);
        $familiares = $user->personas;
        $pacienteActivo = $familiares->find($pacienteId);

        if (!$pacienteId) {
            return view('dashboards.paciente', [
                'proximasCitas' => collect(),
                'recetas' => collect(),
                'laboratorios' => collect(),
                'ecografias' => collect(),
                'historia' => null,
                'familiares' => collect(),
                'pacienteActivo' => null
            ]);
        }

        $proximasCitas = Cita::where('paciente_id', $pacienteId)
            ->where('fecha_cita', '>=', $hoy)
            ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA', 'PENDIENTE_PAGO'])
            ->with(['medico' => fn($q) => $q->withTrashed(), 'especialidad'])
            ->orderBy('fecha_cita')
            ->orderBy('hora_inicio')
            ->get();

        $recetas = RecetaMedica::where('paciente_id', $pacienteId)
            ->with('medico')
            ->latest()
            ->limit(5)
            ->get();

        $laboratorios = SolicitudLaboratorio::where('paciente_id', $pacienteId)
            ->latest()
            ->limit(5)
            ->get();

        $ecografias = SolicitudEcografia::where('paciente_id', $pacienteId)
            ->latest()
            ->limit(5)
            ->get();

        $persona = Persona::withTrashed()->find($pacienteId);
        $historia = $persona ? $persona->historiaClinica : null;

        return view('dashboards.paciente', compact(
            'proximasCitas', 'recetas', 'laboratorios', 'ecografias', 
            'historia', 'familiares', 'pacienteActivo'
        ));
    }

    private function adminDashboard($user)
    {
        $hoy = Carbon::today();
        $mesActual = Carbon::now()->startOfMonth();
        $haceSieteDias = Carbon::today()->subDays(7);

        // --- GESTIÓN FINANCIERA ---
        $ingresosHoy = \App\Models\Venta::whereDate('fecha_emision', $hoy)->sum('total');
        $gastosHoy = \App\Models\Gasto::whereDate('fecha', $hoy)->sum('monto');
        $utilidadHoy = $ingresosHoy - $gastosHoy;
        
        $cuentasPorCobrar = \App\Models\CuentaPorCobrar::where('estado', 'PENDIENTE')->sum('saldo_actual');
        $cuentasPorPagar = \App\Models\CuentaPorPagar::where('estado', 'PENDIENTE')->sum('saldo_actual');

        // --- CONVERSIÓN Y PACIENTES ---
        $pacientesNuevosMes = \App\Models\Persona::where('tipo', 'PACIENTE')
            ->where('created_at', '>=', $mesActual)->count();
        
        $totalVentasHoy = \App\Models\Venta::whereDate('fecha_emision', $hoy)->count();
        $ticketPromedio = $totalVentasHoy > 0 ? $ingresosHoy / $totalVentasHoy : 0;

        $citasHoyCount = \App\Models\Cita::whereDate('fecha_cita', $hoy)->count();
        $noShowsHoy = \App\Models\Cita::whereDate('fecha_cita', $hoy)
            ->whereIn('estado', ['ANULADA', 'NO_ASISTIO'])->count();
        $tasaNoShow = $citasHoyCount > 0 ? ($noShowsHoy / $citasHoyCount) * 100 : 0;

        // --- ALERTAS Y RIESGOS ---
        $alertasStock = \App\Models\Stock::whereColumn('stock_actual', '<=', 'stock_minimo')->count();
        $articulosPorVencer = \App\Models\Articulo::whereNotNull('fecha_vencimiento')
            ->where('fecha_vencimiento', '<=', Carbon::now()->addDays(30))
            ->where('fecha_vencimiento', '>=', Carbon::now())
            ->count();
        
        // Historial de caja reciente para monitoreo operativo (Auditoría)
        $auditoriaCaja = \App\Models\MovimientoCaja::with(['caja', 'usuario'])
            ->orderBy('id', 'desc')->limit(5)->get();

        // --- GRÁFICOS Y RANKINGS ---
        $ventasUltimaSemana = \App\Models\Venta::selectRaw('DATE(fecha_emision) as fecha, SUM(total) as total')
            ->whereDate('fecha_emision', '>=', $haceSieteDias)
            ->groupBy('fecha')->orderBy('fecha', 'asc')->get();

        $chartLabels = []; $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->toDateString();
            $label = Carbon::today()->subDays($i)->translatedFormat('D d');
            $v = $ventasUltimaSemana->firstWhere('fecha', $date);
            $chartLabels[] = $label;
            $chartData[] = $v ? (float)$v->total : 0;
        }

        $rankingMedicos = \App\Models\Cita::whereDate('fecha_cita', $hoy)
            ->where('estado', 'ATENDIDA')
            ->selectRaw('medico_id, COUNT(*) as total')
            ->groupBy('medico_id')
            ->with(['medico' => fn($q) => $q->withTrashed()])
            ->orderBy('total', 'desc')->limit(5)->get();

        $proximasCitas = \App\Models\Cita::whereDate('fecha_cita', $hoy)
            ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA'])
            ->with(['paciente', 'medico', 'especialidad'])
            ->orderBy('hora_inicio')->limit(10)->get();

        $cajaActiva = \App\Models\Caja::where('estado', 'ABIERTA')->where('responsable_id', $user->id)->first() 
            ?: \App\Models\Caja::where('estado', 'ABIERTA')->first();

        return view('dashboards.admin', compact(
            'ingresosHoy', 'utilidadHoy', 'cuentasPorCobrar', 'cuentasPorPagar',
            'pacientesNuevosMes', 'ticketPromedio', 'tasaNoShow',
            'alertasStock', 'articulosPorVencer', 'auditoriaCaja',
            'chartLabels', 'chartData', 'rankingMedicos', 'proximasCitas', 'cajaActiva'
        ));
    }

    public function processQR(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $token = $request->code;

        // Caso 1: Es un Token de Cita (Formato TK-XXXX o QR directo)
        if (str_starts_with($token, 'TK-')) {
            $cita = Cita::where('qr_token', $token)->orWhere('id', str_replace('TK-', '', $token))->first();
        } else {
            $cita = Cita::where('qr_token', $token)->first();
        }

        if ($cita) {
            // Marcar asistencia física si no está atendida
            if ($cita->estado === 'CONFIRMADA' || $cita->estado === 'PENDIENTE') {
                $cita->update(['estado' => 'PRESENTE']);
            }
            
            return response()->json([
                'success' => true,
                'message' => '¡Cita Identificada! Paciente: ' . $cita->paciente->nombre_completo,
                'redirect' => route('pacientes.expediente', $cita->paciente_id)
            ]);
        }

        // Caso 2: Es un Token de Pre-Venta (PED-)
        if (str_starts_with($token, 'PED-')) {
            return response()->json([
                'success' => true,
                'message' => 'Pedido de Pre-Venta Identificado: ' . $token,
                'redirect' => route('preventas.index')
            ]);
        }

        // Caso 3: Es un Token de Paciente (Identificación Digital)
        $persona = Persona::where('qr_token', $token)->first();
        if ($persona) {
            return response()->json([
                'success' => true,
                'message' => 'Paciente Identificado: ' . $persona->nombre_completo,
                'redirect' => route('pacientes.expediente', $persona->id)
            ]);
        }

        // Caso 4: Es un Token de Anaquel (Control de Almacén)
        if (str_starts_with($token, 'ANQ-')) {
            return response()->json([
                'success' => true,
                'message' => 'Ubicación Identificada: Redirigiendo a inventario...',
                'redirect' => route('almacen.anaquel', $token)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'El código QR no es válido o ha expirado.'
        ]);
    }

    private function vendedorDashboard($user)
    {
        $hoy = Carbon::today();
        
        // Ventas que este cajero ha realizado hoy
        $ingresosHoy = Venta::whereDate('fecha_emision', $hoy)
            ->where('usuario_id', $user->id)
            ->sum('total');

        $totalVentasHoy = Venta::whereDate('fecha_emision', $hoy)
            ->where('usuario_id', $user->id)
            ->count();

        // Próximas citas que podrían necesitar cobro (en la sucursal del usuario, si la tuviera, o todas)
        $sucursalId = $user->sucursal_id ?? null;
        
        $proximasCitas = Cita::whereDate('fecha_cita', $hoy)
            ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA'])
            ->when($sucursalId, fn($q) => $q->where('sucursal_id', $sucursalId))
            ->with(['paciente', 'medico', 'especialidad'])
            ->orderBy('hora_inicio')
            ->limit(15)
            ->get();

        // Caja activa del cajero
        $cajaActiva = Caja::where('estado', 'ABIERTA')
            ->where('responsable_id', $user->id)
            ->first();

        // Si no tiene caja asignada como responsable, buscar cualquier caja abierta
        if (!$cajaActiva) {
            $cajaActiva = Caja::where('estado', 'ABIERTA')->first();
        }

        return view('dashboards.vendedor', compact(
            'ingresosHoy', 'totalVentasHoy', 'proximasCitas', 'cajaActiva'
        ));
    }

    private function recepcionistaDashboard($user)
    {
        $hoy = Carbon::today();
        $mañana = Carbon::tomorrow();
        
        // Estadísticas de gestión
        $citasHoy = Cita::whereDate('fecha_cita', $hoy)->count();
        $totalPacientes = Persona::where('tipo', 'PACIENTE')->count();
        $nuevosPacientesHoy = Persona::where('tipo', 'PACIENTE')->whereDate('created_at', $hoy)->count();
        
        // --- NUEVAS FUNCIONES ---
        // 1. Citas para mañana
        $citasMañanaCount = Cita::whereDate('fecha_cita', $mañana)->count();

        // 2. Pacientes en sala de espera (Estado: PRESENTE)
        $pacientesEnSala = Cita::whereDate('fecha_cita', $hoy)
            ->where('estado', 'PRESENTE')
            ->with(['paciente', 'medico', 'especialidad'])
            ->orderBy('updated_at', 'asc') // El primero que llegó arriba
            ->get();

        // 3. Médicos en turno (Los que tienen citas hoy)
        $medicosIds = Cita::whereDate('fecha_cita', $hoy)->distinct()->pluck('medico_id');
        $medicosEnTurno = Persona::whereIn('id', $medicosIds)
            ->with(['especialidades'])
            ->get()
            ->map(function($medico) use ($hoy) {
                // Estado del médico: Si tiene una cita 'ATENDIDA' reciente, está activo
                $ultimaCita = Cita::where('medico_id', $medico->id)
                    ->whereDate('fecha_cita', $hoy)
                    ->orderBy('updated_at', 'desc')
                    ->first();
                
                $medico->estado_actual = $ultimaCita && $ultimaCita->estado == 'ATENDIDA' ? 'Atendiendo' : 'Disponible';
                return $medico;
            });

        // 4. Citas que No Asistieron (Hora inicio ya pasó y siguen en PENDIENTE o CONFIRMADA)
        $citasNoAsistio = Cita::whereDate('fecha_cita', $hoy)
            ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA'])
            ->where('hora_inicio', '<', now()->subMinutes(30)->format('H:i:s')) // 30 min de tolerancia
            ->with(['paciente', 'medico'])
            ->get();
        // -------------------------

        // Citas que requieren atención de recepción
        $proximasCitas = Cita::whereDate('fecha_cita', $hoy)
            ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA'])
            ->with(['paciente', 'medico', 'especialidad'])
            ->orderBy('hora_inicio')
            ->limit(20)
            ->get();

        // Reclamos pendientes (opcional para recepción)
        $reclamosPendientes = LibroReclamacion::where('estado', 'PENDIENTE')->count();

        return view('dashboards.recepcionista', compact(
            'citasHoy', 'totalPacientes', 'nuevosPacientesHoy', 
            'proximasCitas', 'reclamosPendientes',
            'citasMañanaCount', 'pacientesEnSala', 'medicosEnTurno', 'citasNoAsistio'
        ));
    }
}
