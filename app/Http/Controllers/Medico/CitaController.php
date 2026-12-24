<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\Persona;
use App\Models\Especialidad;
use App\Models\Sucursal;
use App\Models\Articulo;
use Illuminate\Support\Facades\Auth;

class CitaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('citas.index');
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $hoy = now()->format('Y-m-d');

        $query = Cita::with([
            'paciente' => fn($q) => $q->withTrashed(),
            'medico' => fn($q) => $q->withTrashed(),
            'especialidad'
        ]);

        // Stats para médico o admin
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            $medicoId = $user->persona_id;
            $stats = [
                'hoy' => Cita::whereDate('fecha_cita', $hoy)->where('medico_id', $medicoId)->count(),
                'pendientes' => Cita::whereDate('fecha_cita', '>=', $hoy)
                    ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA', 'PRESENTE', 'PENDIENTE_PAGO'])
                    ->where('medico_id', $medicoId)->count(),
                'atendidos_hoy' => Cita::whereDate('fecha_cita', $hoy)
                    ->where('estado', 'ATENDIDA')
                    ->where('medico_id', $medicoId)->count(),
            ];
        } else {
            $stats = [
                'hoy' => Cita::whereDate('fecha_cita', $hoy)->count(),
                'pendientes' => Cita::whereDate('fecha_cita', '>=', $hoy)
                    ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA', 'PRESENTE', 'PENDIENTE_PAGO'])
                    ->count(),
                'atendidos_hoy' => Cita::whereDate('fecha_cita', $hoy)
                    ->where('estado', 'ATENDIDA')->count(),
            ];
        }

        // Filtros
        $selectedPaciente = null;
        $selectedMedico = null;

        // Aplicar filtros a la query de la tabla
        if ($request->filled('paciente_id')) {
            $query->where('paciente_id', $request->paciente_id);
            $selectedPaciente = Persona::find($request->paciente_id);
        }

        if ($request->filled('medico_id')) {
            $query->where('medico_id', $request->medico_id);
            $selectedMedico = Persona::find($request->medico_id);
        }

        if ($request->filled('fecha')) {
            $query->whereDate('fecha_cita', $request->fecha);
        } else {
            $query->whereDate('fecha_cita', '>=', $hoy);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        } else {
            // Si no hay filtro de estado, para que coincida con la card 'pendientes',
            // mostramos solo las que están por atender en la vista principal
            $query->whereIn('estado', ['PENDIENTE', 'CONFIRMADA', 'PRESENTE', 'PENDIENTE_PAGO', 'ATENDIDA', 'CANCELADA', 'NO_ASISTIO']);
        }

        $citas = $query->orderBy('fecha_cita', 'asc')->orderBy('hora_inicio', 'asc')->paginate(10)->withQueryString();

        return view('medico.citas.index', compact('citas', 'stats', 'selectedPaciente', 'selectedMedico'));
    }

    /**
     * Show calendar view.
     */
    public function calendar()
    {
        $this->authorize('citas.index');
        return view('medico.citas.calendar');
    }

    /**
     * Get events for FullCalendar.
     */
    public function events(Request $request)
    {
        $this->authorize('citas.index');
        $start = $request->input('start');
        $end = $request->input('end');
        
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = Cita::with([
                'paciente' => fn($q) => $q->withTrashed(),
                'medico' => fn($q) => $q->withTrashed()
            ])
            ->whereBetween('fecha_cita', [$start, $end])
            ->where('estado', '!=', 'CANCELADA');

        // Si es médico, solo ver sus propias citas en el calendario
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            $query->where('medico_id', $user->persona_id);
        }

        $citas = $query->get();

        $events = $citas->map(function ($cita) {
            $color = '#3b82f6'; // Default blue
            if ($cita->estado == 'CONFIRMADA') $color = '#1d4ed8';
            if ($cita->estado == 'PRESENTE') $color = '#6366f1'; // Indigo
            if ($cita->estado == 'ATENDIDA') $color = '#10b981';
            if ($cita->estado == 'PENDIENTE') $color = '#eab308';

            return [
                'id' => $cita->id,
                'title' => ($cita->paciente?->nombre_completo ?? 'Paciente') . ' - ' . ($cita->medico?->nombre_completo ?? 'Médico'),
                'start' => $cita->fecha_cita->format('Y-m-d') . 'T' . $cita->hora_inicio,
                'end' => $cita->fecha_cita->format('Y-m-d') . 'T' . $cita->hora_fin,
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'paciente' => $cita->paciente?->nombre_completo ?? 'No encontrado',
                    'medico' => $cita->medico?->nombre_completo ?? 'No asignado',
                    'estado' => $cita->estado,
                ]
            ];
        });

        return response()->json($events);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        \Log::info('Accediendo a CitaController@create');
        try {
            $this->authorize('citas.create');
        } catch (\Exception $e) {
            \Log::error('Error de autorización en CitaController@create: ' . $e->getMessage());
            abort(403, 'No tienes permiso para crear citas.');
        }
        
        // Cargamos especialidades y sucursales (pocos datos)
        $especialidades = Especialidad::where('activo', true)->orderBy('nombre')->get();
        $sucursales = Sucursal::where('activo', true)->get();
        
        // No cargamos todos los pacientes/médicos aquí para evitar lentitud
        // Los enviaremos vacíos y usaremos Select2 con AJAX en la vista
        $pacientes = collect(); 
        $medicos = Persona::where('tipo', 'MEDICO')->where('activo', true)->get();
        $servicios = Articulo::where('es_servicio', true)->where('activo', true)->get();

        return view('medico.citas.create', compact('pacientes', 'medicos', 'especialidades', 'sucursales', 'servicios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('citas.create');
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'paciente_id' => 'required|exists:personas,id',
            'medico_id' => 'required|exists:personas,id',
            'especialidad_id' => 'required|exists:especialidades,id',
            'sucursal_id' => 'required|exists:sucursales,id',
            'fecha_cita' => 'required|date|after_or_equal:today',
            'hora_inicio' => 'required',
            'hora_fin' => 'required|after:hora_inicio',
            'tipo_cita' => 'required|string',
            'servicio_id' => 'required|exists:articulos,id',
        ]);

        // Validar traslape (Fórmula Universal de Solapamiento)
        $exists = Cita::where('medico_id', $validated['medico_id'])
            ->where('fecha_cita', $validated['fecha_cita'])
            ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA', 'PENDIENTE_PAGO']) // Solo chocan si están activas
            ->where('hora_inicio', '<', $validated['hora_fin'])
            ->where('hora_fin', '>', $validated['hora_inicio'])
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'El médico ya tiene una cita activa que se cruza con este horario.')->withErrors(['hora_inicio' => 'Conflicto de horario detectado.']);
        }

        $cita = Cita::create([
            'paciente_id' => $validated['paciente_id'],
            'medico_id' => $validated['medico_id'],
            'especialidad_id' => $validated['especialidad_id'],
            'sucursal_id' => $validated['sucursal_id'],
            'fecha_cita' => $validated['fecha_cita'],
            'hora_inicio' => $validated['hora_inicio'],
            'hora_fin' => $validated['hora_fin'],
            'tipo_cita' => $validated['tipo_cita'],
            'estado' => 'PENDIENTE_PAGO',
            'servicio_id' => $validated['servicio_id'],
            'monto_total' => Articulo::find($validated['servicio_id'])->precio_venta ?? 0,
            'observaciones' => $request->observaciones,
            'usuario_id' => Auth::id(),
        ]);

        // Redirigir al ticket provisional con QR para que el paciente vaya a caja
        return redirect()->route('citas.ticket', $cita->id)
            ->with('success', 'Cita registrada. Imprima o muestre el ticket al paciente para que pague en caja.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cita $cita)
    {
        $this->authorize('citas.edit');
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        $medicos = Persona::where('tipo', 'MEDICO')->get();
        $especialidades = Especialidad::all();
        $sucursales = Sucursal::where('activo', true)->get();
        $servicios = Articulo::where('es_servicio', true)->where('activo', true)->get();
        return view('medico.citas.edit', compact('cita', 'pacientes', 'medicos', 'especialidades', 'sucursales', 'servicios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cita $cita)
    {
        $this->authorize('citas.edit');
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'paciente_id' => 'required|exists:personas,id',
            'medico_id' => 'required|exists:personas,id',
            'especialidad_id' => 'required|exists:especialidades,id',
            'sucursal_id' => 'required|exists:sucursales,id',
            'fecha_cita' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fin' => 'required|after:hora_inicio',
            'tipo_cita' => 'required|string',
            'servicio_id' => 'required|exists:articulos,id',
            'estado' => 'required|string',
        ]);

        // Validar traslape (excluyendo la cita actual)
        $exists = Cita::where('medico_id', $validated['medico_id'])
            ->where('id', '!=', $cita->id)
            ->where('fecha_cita', $validated['fecha_cita'])
            ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA', 'PENDIENTE_PAGO'])
            ->where('hora_inicio', '<', $validated['hora_fin'])
            ->where('hora_fin', '>', $validated['hora_inicio'])
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['hora_inicio' => 'El médico ya tiene una cita programada en ese horario.']);
        }

        $validated['monto_total'] = Articulo::find($validated['servicio_id'])->precio_venta ?? 0;
        $cita->update($validated + ['observaciones' => $request->observaciones]);

        return redirect()->route('citas.index')->with('success', 'Cita actualizada correctamente.');
    }

    /**
     * Update status quickly.
     */
    public function updateStatus(Request $request, Cita $cita)
    {
        $this->authorize('citas.edit');
        $request->validate([
            'estado' => 'required|in:PENDIENTE,CONFIRMADA,ATENDIDA,CANCELADA,NO_ASISTIO,PENDIENTE_PAGO'
        ]);

        $cita->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado de la cita actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cita $cita)
    {
        $this->authorize('citas.delete');
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            abort(403, 'Los médicos no tienen autorización para eliminar citas.');
        }

        $cita->delete();

        return redirect()->route('citas.index')->with('success', 'Cita eliminada correctamente.');
    }

    public function downloadTicket(Cita $cita)
    {
        return $this->generateTicketPdf($cita);
    }

    public function downloadTicketPublic($token)
    {
        $cita = Cita::where('qr_token', $token)->firstOrFail();
        return $this->generateTicketPdf($cita);
    }

    private function generateTicketPdf(Cita $cita)
    {
        $cita->load(['paciente', 'medico', 'especialidad', 'sucursal']);
        
        $logoUrl = \App\Models\Configuracion::get('logo_url');
        $logoBase64 = null;

        if ($logoUrl) {
            try {
                // Intentar obtener el path local si es una URL local o base64 si es externa
                if (str_contains($logoUrl, 'storage/')) {
                    $path = public_path(str_replace(url('/'), '', $logoUrl));
                    if (file_exists($path)) {
                        $type = pathinfo($path, PATHINFO_EXTENSION);
                        $data = file_get_contents($path);
                        $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                    }
                } else {
                    // Si es una URL completa, intentar descargarla
                    $data = file_get_contents($logoUrl);
                    $logoBase64 = 'data:image/png;base64,' . base64_encode($data);
                }
            } catch (\Exception $e) {
                // Fallback silencioso si falla la imagen
            }
        }

        // Generar QR como base64 SVG para asegurar renderizado en PDF
        $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(150)
            ->color(26, 86, 219)
            ->generate($cita->qr_token);
        
        $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrCode);

        // Calcular correlativo diario (Turno)
        $turno = \App\Models\Cita::whereDate('fecha_cita', $cita->fecha_cita)
            ->where('id', '<=', $cita->id)
            ->count();

        $config = [
            'empresa' => \App\Models\Configuracion::get('empresa_nombre', 'Clínica Morconsul'),
            'logo' => $logoBase64,
            'direccion' => \App\Models\Configuracion::get('empresa_direccion', 'Dirección de la Clínica'),
            'telefono' => \App\Models\Configuracion::get('empresa_telefono', 'Teléfono de contacto'),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('medico.citas.ticket', compact('cita', 'config', 'qrBase64', 'turno'));
        
        return $pdf->download('ticket-cita-' . $cita->id . '.pdf');
    }

    public function findByTicket(Request $request)
    {
        $ticket = $request->input('ticket');
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Código no proporcionado.']);
        }

        // Verificar si es código corto o solo números (Ej. TK-00064, TK-64, 00064, 64, TK-TK-00064)
        $cleanTicket = strtoupper(trim($ticket));
        
        if (preg_match('/^(?:TK-)*0*(\d+)$/', $cleanTicket, $matches)) {
            $id = (int) $matches[1];
            $cita = Cita::find($id);
        } else {
            // Buscar por token QR exacto o quitando el prefijo TK- si el lector lo duplicó
            $cita = Cita::where('qr_token', $ticket)
                        ->orWhere('qr_token', 'TK-' . $ticket)
                        ->orWhere('qr_token', str_replace('TK-', '', $ticket))
                        ->first();
        }

        if (!$cita) {
            return response()->json(['success' => false, 'message' => 'El código de ticket o QR no es válido o no se encuentra.']);
        }

        if ($cita->estado !== 'PENDIENTE_PAGO') {
            return response()->json(['success' => false, 'message' => 'Esta cita ya fue pagada o cancelada (Estado: ' . $cita->estado . ').']);
        }

        $cita->load(['paciente', 'medico', 'especialidad', 'servicio']);

        return response()->json([
            'success' => true,
            'cita' => [
                'id' => $cita->id,
                'paciente_id' => $cita->paciente_id,
                'paciente_nombre' => $cita->paciente->nombre_completo,
                'paciente_documento' => $cita->paciente->documento_numero,
                'medico_nombre' => $cita->medico->apellidos ?? $cita->medico->nombres,
                'especialidad' => $cita->especialidad->nombre ?? 'General',
                'fecha_cita' => $cita->fecha_cita->format('d/m/Y'),
                'hora_inicio' => \Carbon\Carbon::parse($cita->hora_inicio)->format('g:i A'),
                'servicio_id' => $cita->servicio_id,
                'servicio_nombre' => $cita->servicio->nombre ?? 'CONSULTA MÉDICA',
                // Enviamos el precio base configurado (monto_total de la cita o 0 para que se defina)
                'monto' => $cita->monto_total
            ]
        ]);
    }

    public function marcarAsistenciaQr(Request $request)
    {
        $ticket = $request->input('ticket');
        
        // Buscar la cita
        $cita = Cita::where('qr_token', $ticket)
                    ->orWhere('qr_token', 'TK-' . $ticket)
                    ->orWhere('qr_token', str_replace('TK-', '', $ticket))
                    ->first();

        if (!$cita) {
            return response()->json(['success' => false, 'message' => 'Ticket no encontrado.']);
        }

        // Si ya está atendida o cancelada, no permitir
        if (in_array($cita->estado, ['ATENDIDA', 'CANCELADA', 'NO_ASISTIO'])) {
            return response()->json(['success' => false, 'message' => 'La cita ya se encuentra en estado: ' . $cita->estado]);
        }

        // Marcar asistencia
        $cita->update(['estado' => 'PRESENTE']);

        return response()->json([
            'success' => true,
            'message' => 'Asistencia confirmada para: ' . ($cita->paciente->nombre_completo ?? 'Paciente')
        ]);
    }
}
